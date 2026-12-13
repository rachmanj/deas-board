<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Support\SessionWorkload;

class WorkloadController extends Controller
{
    public function index()
    {
        $data = SessionWorkload::build();
        $rows = $data['rows'];

        $maxOpenTotal = 0;
        $maxDone = 0;

        foreach ($rows as $row) {
            $maxOpenTotal = max($maxOpenTotal, $row['open_total']);
            $maxDone = max($maxDone, $row['done_30d']);
        }

        foreach ($rows as &$row) {
            $row['open_pct'] = [
                'todo' => $this->segmentPct($row['open']['todo'], $maxOpenTotal),
                'in_progress' => $this->segmentPct($row['open']['in_progress'], $maxOpenTotal),
                'blocked' => $this->segmentPct($row['open']['blocked'], $maxOpenTotal),
                'review' => $this->segmentPct($row['open']['review'], $maxOpenTotal),
            ];
            $row['done_pct'] = $this->segmentPct($row['done_30d'], $maxDone);
        }
        unset($row);

        return view('workload.index', [
            'rows' => $rows,
            'totals' => $data['totals'],
            'sessionsCount' => $data['sessions_count'],
            'maxOpenTotal' => $maxOpenTotal,
            'maxDone' => $maxDone,
            'pageTitle' => 'Workload',
        ]);
    }

    private function segmentPct(int $count, int $max): float
    {
        if ($count <= 0 || $max <= 0) {
            return 0.0;
        }

        return max(2.0, $count / $max * 100);
    }
}
