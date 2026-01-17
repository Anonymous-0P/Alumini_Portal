<?php

namespace App\Policies;

use App\Models\Job;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class JobPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any jobs.
     */
    public function viewAny(User $user)
    {
        return true; // All authenticated users can view jobs
    }

    /**
     * Determine whether the user can view the job.
     * Only approved jobs are visible to all users.
     * Pending/rejected jobs are only visible to the poster and super admin.
     */
    public function view(User $user, Job $job)
    {
        // Approved jobs are visible to all
        if ($job->status === 'approved') {
            return true;
        }

        // Super admin can view all jobs
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Job poster can view their own pending/rejected jobs
        if ($job->posted_by === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create jobs.
     * Alumni and admins can create jobs (alumni jobs require approval)
     */
    public function create(User $user)
    {
        return $user->isSuperAdmin() || $user->isDepartmentAdmin() || $user->isChapterAdmin() || $user->isAlumnus();
    }

    /**
     * Determine whether the user can update the job.
     */
    public function update(User $user, Job $job)
    {
        // Super admin can update any job
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Job poster can update their own job
        if ($job->posted_by === $user->id) {
            return true;
        }

        // Department admin can update jobs in their institution
        if ($user->isDepartmentAdmin() && $job->institution_id === $user->institution_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the job.
     */
    public function delete(User $user, Job $job)
    {
        // Super admin can delete any job
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Job poster can delete their own job
        if ($job->posted_by === $user->id) {
            return true;
        }

        // Department admin can delete jobs in their institution
        if ($user->isDepartmentAdmin() && $job->institution_id === $user->institution_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the job.
     */
    public function restore(User $user, Job $job)
    {
        return $this->delete($user, $job);
    }

    /**
     * Determine whether the user can permanently delete the job.
     */
    public function forceDelete(User $user, Job $job)
    {
        return $user->isSuperAdmin();
    }
}
