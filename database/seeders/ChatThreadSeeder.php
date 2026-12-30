<?php

namespace Database\Seeders;

use App\Models\ChatMessage;
use App\Models\ChatThread;
use App\Models\User;
use Illuminate\Database\Seeder;

class ChatThreadSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::role('student')->get();

        foreach ($users as $user) {
            $thread = ChatThread::create([
                'user_id' => $user->id,
                'title' => 'A chat about trigonometry',
            ]);

            ChatMessage::create([
                'chat_thread_id' => $thread->id,
                'role' => 'user',
                'message' => 'Can you explain the difference between sine and cosine?',
            ]);

            ChatMessage::create([
                'chat_thread_id' => $thread->id,
                'role' => 'assistant',
                'message' => 'Of course! In a right triangle, sine is the ratio of the opposite side to the hypotenuse, and cosine is the ratio of the adjacent side to the hypotenuse. On the Desmos calculator, try graphing y = sin(x) and y = cos(x) to see that cosine is sine shifted by 90°.',
            ]);
        }

        $this->command?->info('✓ Chat threads and messages seeded.');
    }
}
