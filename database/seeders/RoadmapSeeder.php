<?php

namespace Database\Seeders;

use App\Models\Roadmap;
use App\Models\User;
use Illuminate\Database\Seeder;

class RoadmapSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::role('student')->get();

        foreach ($users as $user) {
            $currentScore = $user->studentProfile->sat_current_score ?? 500;
            $goalScore = $user->studentProfile->sat_goal_score ?? 800;

            Roadmap::create([
                'user_id' => $user->id,
                'current_score' => $currentScore,
                'goal_score' => $goalScore,
                'estimated_weeks' => rand(4, 12),
                'daily_study_minutes' => rand(30, 90),
                // Same shape RoadmapService::buildWeeklyPlan() writes: week, focus, tasks[].
                'weekly_plan' => [
                    $this->week(1, 'Algebra Fundamentals Review', [true, true, true]),
                    $this->week(2, 'Linear Equations & Systems Practice', [true, rand(0, 1) === 1, false]),
                    $this->week(3, 'Geometry & Special Right Triangles', [false, false, false]),
                    $this->week(4, 'Full Length SAT Practice Test 1', [false, false, false]),
                ],
                // Same shape RoadmapService::buildMonthlyPlan() writes: month, goal, target_score.
                'monthly_plan' => [
                    ['month' => 1, 'goal' => 'Deep dive into Algebra and core skills', 'target_score' => min(800, (int) round(($currentScore + $goalScore) / 2))],
                    ['month' => 2, 'goal' => 'Final comprehensive review and full mock practice tests', 'target_score' => min(800, $goalScore)],
                ],
                'completion_percent' => rand(10, 50),
                'status' => 'active',
                'generated_at' => now()->subDays(rand(1, 10)),
            ]);
        }

        $this->command?->info('✓ Roadmaps seeded in English.');
    }

    /** One week of the plan with its three standard tasks; $done marks each task completed or not. */
    private function week(int $week, string $focus, array $done): array
    {
        $titles = ['Theory and key formulas review', 'Targeted practice problem set', 'Review mistakes using Desmos AI Tutor'];
        $tasks = [];
        foreach ($titles as $i => $title) {
            $tasks[] = ['id' => 'w'.$week.'t'.($i + 1), 'title' => "{$focus}: {$title}", 'completed' => (bool) ($done[$i] ?? false)];
        }

        return ['week' => $week, 'focus' => $focus, 'tasks' => $tasks];
    }
}
