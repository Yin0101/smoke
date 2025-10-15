<?php

namespace App\Policies;

use App\User;
use App\BaseModel;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy extends BasePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the base model.
     *
     * @param  \App\User  $user
     * @param  \App\BaseModel  $model
     * @return mixed
     */


    public function view(User $user, BaseModel $model)
    {
        if($model->id == $user->id){
            return true;
        }

        return parent::view($user, $model);
    }

    public function update(User $user, BaseModel $model)
    {

        if($model->id == $user->id){
            return true;
        }

        return parent::update($user, $model);
    }

    public function delete(User $user, BaseModel $model)
    {
        if($model->id == $user->id){
            return false;
        }

        return parent::delete($user, $model);
    }

    public function back(User $user, BaseModel $model)
    {

        if(!parent::view($user, $model)){
            return false;
        }

        return parent::back($user, $model);
    }

}
