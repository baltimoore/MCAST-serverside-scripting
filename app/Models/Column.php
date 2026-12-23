<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Column extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'order',
        'board_id',
    ];

    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    public function cards()
    {
        return $this->hasMany(Card::class)->orderBy('order')->orderBy('id');
    }

    // Default actions to do when creating
    protected static function booted() : void
    {
        static::creating(function (self $col): void {
            if ($col->order == null) {
                self::boot_order($col);
            }
        });
    }

    protected static function boot_order(self $col): void
    {
        // Find the max position for the specific board this col belongs to
        $maxOrder = static::where('board_id', $col->board_id)
            ->max('order');

        // maxPosition can be null, if board had no items
        // we're starting indexing from 0, since unsigned
        $col->order = ($maxOrder === null) ?
            0 : $maxOrder + 1;
    }
}
