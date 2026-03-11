<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model {
    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone_number', 
        'job_id', 'salary', 'department_id'
    ];
    
    public function job() {
        return $this->belongsTo(Job::class);
    }
    
    public function department() {
        return $this->belongsTo(Department::class);
    }

    public function dependents() {
        return $this->hasMany(Dependent::class);
    }

    
    // Self-referencing: employee as manager of other employees
    public function subordinates() {
        return $this->hasMany(Employee::class, 'manager_id');
    }
    
    // Self-referencing: employee's own manager
    public function manager() {
        return $this->belongsTo(Employee::class, 'manager_id');
    }
}

