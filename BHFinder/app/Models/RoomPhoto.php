<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class RoomPhoto extends Model
{
    use HasFactory;

    protected $fillable = ['room_id', 'filename'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // Helper to get the full URL
    public function url()
    {
        return Storage::disk('public')->url($this->filename);
    }
}
