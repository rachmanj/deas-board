<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SessionWorkload
{
    private const OPEN_STATUSES = ['todo', 'in_progress', 'blocked', 'review'];

    /**
     * @return array{
     *     rows: list<array<string, mixed>>,
     *     totals: array<string, int>,
     *     sessions_count: int,
     * }
     */
    public static function build(): array
    {
        $now = now();

        $sessions = DB::table('sessions')
            ->select('id', 'label', 'is_active', 'last_seen_at', 'topic_id')
            ->orderBy('label')
            ->get();

        $open = DB::table('tasks')
            ->select('assignee_session_id', 'status', DB::raw('COUNT(*) as total'))
            ->where('status', '!=', 'done')
            ->whereNull('deleted_at')
            ->groupBy('assignee_session_id', 'status')
            ->get();

        $done30d = DB::table('tasks')
            ->select('assignee_session_id', DB::raw('COUNT(*) as total'))
            ->where('status', 'done')
            ->where('done_at', '>=', $now->copy()->subDays(30))
            ->whereNull('deleted_at')
            ->groupBy('assignee_session_id')
            ->get();

        $comments7d = DB::table('task_comments as tc')
            ->join('tasks as t', 't.id', '=', 'tc.task_id')
            ->select('t.assignee_session_id', DB::raw('COUNT(*) as total'))
            ->where('tc.created_at', '>=', $now->copy()->subDays(7))
            ->whereNull('tc.deleted_at')
            ->whereNull('t.deleted_at')
            ->groupBy('t.assignee_session_id')
            ->get();

        $hanging = DB::table('tasks')
            ->select('assignee_session_id', DB::raw('COUNT(*) as total'))
            ->where('status', 'in_progress')
            ->where('updated_at', '<', $now->copy()->subHours(2))
            ->whereNull('deleted_at')
            ->groupBy('assignee_session_id')
            ->get();

        $lastComment = DB::table('task_comments as tc')
            ->join('tasks as t', 't.id', '=', 'tc.task_id')
            ->select('t.assignee_session_id', DB::raw('MAX(tc.created_at) as latest'))
            ->whereNull('tc.deleted_at')
            ->whereNull('t.deleted_at')
            ->groupBy('t.assignee_session_id')
            ->get();

        $hasUnassigned = DB::table('tasks')
            ->whereNull('assignee_session_id')
            ->whereNull('deleted_at')
            ->exists();

        $openMap = self::keyedOpen($open);
        $doneMap = self::keyedCount($done30d);
        $commentsMap = self::keyedCount($comments7d);
        $hangingMap = self::keyedCount($hanging);
        $lastCommentMap = self::keyedLatest($lastComment);

        $rows = [];

        foreach ($sessions as $session) {
            $id = (int) $session->id;
            $openCounts = $openMap[$id] ?? self::emptyOpen();

            $rows[] = [
                'id' => $id,
                'label' => $session->label,
                'is_active' => (bool) $session->is_active,
                'topic_id' => $session->topic_id,
                'open' => $openCounts,
                'open_total' => array_sum($openCounts),
                'done_30d' => $doneMap[$id] ?? 0,
                'comments_7d' => $commentsMap[$id] ?? 0,
                'hanging' => $hangingMap[$id] ?? 0,
                'last_activity' => self::latest([
                    $session->last_seen_at,
                    $lastCommentMap[$id] ?? null,
                ]),
            ];
        }

        if ($hasUnassigned) {
            $openCounts = $openMap['unassigned'] ?? self::emptyOpen();

            $rows[] = [
                'id' => null,
                'label' => 'Unassigned',
                'is_active' => false,
                'topic_id' => null,
                'open' => $openCounts,
                'open_total' => array_sum($openCounts),
                'done_30d' => $doneMap['unassigned'] ?? 0,
                'comments_7d' => $commentsMap['unassigned'] ?? 0,
                'hanging' => $hangingMap['unassigned'] ?? 0,
                'last_activity' => $lastCommentMap['unassigned'] ?? null,
            ];
        }

        usort($rows, function (array $a, array $b) {
            if ($a['open_total'] !== $b['open_total']) {
                return $b['open_total'] <=> $a['open_total'];
            }

            if ($a['done_30d'] !== $b['done_30d']) {
                return $b['done_30d'] <=> $a['done_30d'];
            }

            return strcmp($a['label'], $b['label']);
        });

        $totals = [
            'open_total' => 0,
            'done_30d' => 0,
            'comments_7d' => 0,
            'hanging' => 0,
            'blocked' => 0,
        ];

        foreach ($rows as $row) {
            $totals['open_total'] += $row['open_total'];
            $totals['done_30d'] += $row['done_30d'];
            $totals['comments_7d'] += $row['comments_7d'];
            $totals['hanging'] += $row['hanging'];
            $totals['blocked'] += $row['open']['blocked'];
        }

        return [
            'rows' => $rows,
            'totals' => $totals,
            'sessions_count' => $sessions->count(),
        ];
    }

    /**
     * @return array<int|string, array<string, int>>
     */
    private static function keyedOpen($rows): array
    {
        $map = [];

        foreach ($rows as $row) {
            if (! in_array($row->status, self::OPEN_STATUSES, true)) {
                continue;
            }

            $key = $row->assignee_session_id !== null ? (int) $row->assignee_session_id : 'unassigned';

            if (! isset($map[$key])) {
                $map[$key] = self::emptyOpen();
            }

            $map[$key][$row->status] = (int) $row->total;
        }

        return $map;
    }

    /**
     * @return array<int|string, int>
     */
    private static function keyedCount($rows): array
    {
        $map = [];

        foreach ($rows as $row) {
            $key = $row->assignee_session_id !== null ? (int) $row->assignee_session_id : 'unassigned';
            $map[$key] = (int) $row->total;
        }

        return $map;
    }

    /**
     * @return array<int|string, Carbon>
     */
    private static function keyedLatest($rows): array
    {
        $map = [];

        foreach ($rows as $row) {
            $key = $row->assignee_session_id !== null ? (int) $row->assignee_session_id : 'unassigned';
            $map[$key] = Carbon::parse($row->latest);
        }

        return $map;
    }

    /**
     * @return array<string, int>
     */
    private static function emptyOpen(): array
    {
        return [
            'todo' => 0,
            'in_progress' => 0,
            'blocked' => 0,
            'review' => 0,
        ];
    }

    /**
     * @param  list<string|Carbon|null>  $values
     */
    private static function latest(array $values): ?Carbon
    {
        $latest = null;

        foreach ($values as $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $candidate = $value instanceof Carbon ? $value : Carbon::parse($value);

            if ($latest === null || $candidate->greaterThan($latest)) {
                $latest = $candidate;
            }
        }

        return $latest;
    }
}
