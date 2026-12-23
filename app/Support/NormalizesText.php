<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

trait NormalizesText
{
    /**
     * Register the model "saving" hook to normalize registered text fields.
     *
     * Models using this trait must declare:
     *     protected array $normalizedFields = ['title', 'description_md'];
     */
    protected static function bootNormalizesText(): void
    {
        static::saving(function (Model $model) {
            foreach ($model->normalizedFields as $field) {
                $value = $model->getAttribute($field);

                if (is_string($value)) {
                    $model->setAttribute($field, TextNormalizer::clean($value));
                }
            }
        });
    }
}
