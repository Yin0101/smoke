<?php

namespace App;

use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Notifications\Notifiable;

class User extends BaseModel implements
    AuthenticatableContract,
    AuthorizableContract,
    CanResetPasswordContract
{
    use Notifiable;
    use Authenticatable, Authorizable, CanResetPassword;

    protected $hidden = [
        'password', 'remember_token', 'otp', 'otp_expiry'
    ];

    protected $fillable = ['otp', 'otp_expiry', 'updated_by'];

    public function getSection(){
        return 'user';
    }

    public function passwordSecurity()
    {
        return $this->hasOne('App\PasswordSecurity');
    }

    public function role(){
        return $this->hasOne(\App\Role::class, 'id', 'role_id');
    }

    public function isSuperAdmin(){
        return $this->role->is_super_admin ?? false;
    }

    public function hasPermission($section, $type = 'view'){
        $permissions = $this->role->permissions;
        return $this->role->is_super_admin || (isset($permissions[$section][$type]) && $permissions[$section][$type] === '1');
    }

    public function hasPermissionIn($sections, $type = 'view'){
        foreach ($sections as $key => $section) {
            if($this->hasPermission($section, $type)){
                return true;
            }
        }
        return false;
    }
}
