<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name','last_name','email','phone','department','position','dob','gender','marital_status','education','experience','skills','language','linkedin','github','address','city','country'
        // diğer alanlar eklenebilir
    ];
}
