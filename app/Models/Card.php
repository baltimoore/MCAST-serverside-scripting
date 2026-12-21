<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'order',
        'column_id'
    ];

    public function column()
    {
        return $this->belongsTo(Column::class);
    }

    // Default actions to do when creating
    protected static function booted() : void
    {
        static::creating(function (self $card): void {
            // Find the max position for the specific column this card belongs to
            $maxOrder = static::where('column_id', $card->column_id)
                ->max('order');

            // maxPosition can be null, if column had no items
            // we're starting indexing from 0, since unsigned
            $card->order = ($maxOrder === null) ?
                0 : $maxOrder + 1;
        });
    }
}
