<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Dependent extends Model {
    protected $fillable = ['first_name', 'last_name', 'relationship', 'date_of_birth', 'employee_id'];
    
    public function employee() {
        return $this->belongsTo(Employee::class);
    }
}
