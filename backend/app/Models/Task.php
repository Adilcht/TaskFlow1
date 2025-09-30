<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Task extends Model
{
    use HasFactory;

    // الحقول لي قابلين للـ mass assignment
    protected $fillable = [
        'title',
        'description',
        'status',
        'assigned_to',
        'created_by',
    ];

    /**
     * 🔹 User لي مسند ليه التاش (assigned_to)
     */
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * 🔹 User لي دار/خلق التاش (created_by)
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
