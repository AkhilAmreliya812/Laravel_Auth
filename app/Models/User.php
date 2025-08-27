<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'gender',
        'dob',
        'role',
        'country',
        'state',
        'city',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected function getUsers() {
        return DB::table('users')->get();
    }

    protected function getUserById($id) {
        return DB::table('users')->where('id',$id)->first();
    }

    protected function deleteUser($id) {
        return DB::table('users')->where('id',$id)->delete();
    }

    function setNameAttribute($name) {
        $this->attributes['name']=ucfirst(strtoLower($name));
    }

    function setEmailAttribute($email) {
        $this->attributes['email']=strtoLower($email);
    }

    public static function emailExist($email) {
        $result = self::where('email',$email)->first();
        return $result;
    }

    public static function updatePassword($email,$password) {
        //dd($email,$password);
        $result = self::where('email',$email)->update(['password' => Hash::make($password)]);
       // dd($result);
    }

    
}
