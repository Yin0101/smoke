<?php

namespace App\Policies;

use App\User;
use App\BaseModel;
use Illuminate\Auth\Access\HandlesAuthorization;

class BasePolicy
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
        return $user->hasPermission($model->getSection(), 'view');
    }

    public function add(User $user, BaseModel $model)
    {
        return $user->hasPermission($model->getSection(), 'add') && !$model->read_only;
    }

    public function update(User $user, BaseModel $model)
    {
        return $user->hasPermission($model->getSection(), 'update') && !$model->read_only;
    }

    public function delete(User $user, BaseModel $model)
    {

        // disallow delete if category has child
        if($model->is_category && (!empty($model->childs->toArray()) || !empty($model->child_cats->toArray()))){
            return false;
        }

        // disallow delete for page
        if($model->is_page){
            return false;
        }

        return ($model->exists || $model->config_model)  && $user->hasPermission($model->getSection(), 'delete');
    }

    public function back(User $user, BaseModel $model)
    {
        // disallow back for page
        return !$model->is_page;
    }

    public function arrange(User $user, BaseModel $model)
    {
        return $this->update($user, $model) && $model->order_by_key == 'arrange';
    }

}
