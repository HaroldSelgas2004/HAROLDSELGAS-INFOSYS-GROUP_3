<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','name','description','location','price','type'];

    public function photos()
    {
        return $this->hasMany(RoomPhoto::class);
    }
}
