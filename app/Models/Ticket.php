<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ticket extends Model
{
     protected $table = 'tickets';

     protected $fillable = [
        'ticket_id',
        'user_id',
        'category_id',
        'title',
        'description',
        'priority',
        'status',
        'attachment'
     ];

     protected static function booted()
     {
         static::creating(function ($ticket) {
             if (empty($ticket->ticket_id)) {
                 $ticket->ticket_id = 'TKT-' . Str::upper(Str::random(10));
             }
         });
     }

     public function user(){
        return $this->belongsTo(User::class, 'user_id');
     }

    public function category(){
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function replies(){
        return $this->hasMany(Reply::class);
    }
}
   
