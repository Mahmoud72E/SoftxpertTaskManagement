<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\User;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::where('role', 'manager')->first();
        $users = User::where('role', 'user')->get();

        // Create tasks and assign to users
        $users->each(function ($user) {
            Task::factory()->count(3)->create([
                'assignee_id' => $user->id,
                'status' => 'pending',
            ]);
        });

        // Add dependencies between some tasks
        $allTasks = Task::all();
        $firstTask = $allTasks->first();
        $dependentTasks = $allTasks->skip(1)->take(2);

        if ($firstTask && $dependentTasks->count()) {
            $firstTask->dependencies()->sync($dependentTasks->pluck('id'));
        }
    }
}
