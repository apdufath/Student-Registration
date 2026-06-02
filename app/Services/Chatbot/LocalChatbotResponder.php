<?php

namespace App\Services\Chatbot;

use App\Models\Student;
use App\Models\User;
use App\Services\AttendanceStatsService;
use Illuminate\Support\Str;

class LocalChatbotResponder
{
    public function __construct(
        private ChatContextBuilder $contextBuilder,
        private AttendanceStatsService $attendanceStats,
    ) {}

    public function respond(string $message, User $user): string
    {
        $text = Str::lower(trim($message));

        if ($text === '' || $text === 'hi' || $text === 'hello' || str_contains($text, 'help')) {
            return $this->helpMessage($user);
        }

        if (preg_match('/how many students|total students|number of students/', $text)) {
            $count = Student::count();

            return "There are currently **{$count}** registered students in the system.";
        }

        if (preg_match('/attendance today|present today|absent today|late today|attendance rate/', $text)) {
            $stats = $this->attendanceStats->forDate(now());

            return "Today's attendance summary:\n".
                "- Present: {$stats['present']}\n".
                "- Absent: {$stats['absent']}\n".
                "- Late: {$stats['late']}\n".
                "- Excused: {$stats['excused']}\n".
                "- Attendance rate: {$stats['rate']}%";
        }

        if (preg_match('/recent (student|registration)/', $text)) {
            $students = Student::query()->latest()->take(5)->get(['name', 'email', 'created_at']);
            if ($students->isEmpty()) {
                return 'No student registrations found yet.';
            }

            $list = $students->map(fn ($s) => "- {$s->name} ({$s->email}) — {$s->created_at->format('M d, Y')}")->implode("\n");

            return "Recent student registrations:\n{$list}";
        }

        if (preg_match('/find student|search student|student named|look up student|student called/', $text, $matches)) {
            $name = $this->extractSearchTerm($text, ['find student', 'search student', 'student named', 'look up student', 'student called', 'named', 'called']);
            if ($name) {
                return "Student lookup results:\n".$this->contextBuilder->searchStudents($name);
            }
        }

        if (preg_match('/register a student|add student|create student/', $text)) {
            if (! $user->isAdmin()) {
                return 'Only administrators can register new students. You can view and search student records from the Students page.';
            }

            return "To register a student:\n1. Open **Students** in the sidebar\n2. Click **+ Add Student**\n3. Fill in name, address, phone, email, and optional photo\n4. Save the record";
        }

        if (preg_match('/take attendance|mark attendance|record attendance/', $text)) {
            if (! $user->isAdmin()) {
                return 'Only administrators can take attendance. You can view attendance records from the **Attendance** page.';
            }

            return "To take attendance:\n1. Go to **Attendance** → **Take Attendance**\n2. Select the date\n3. Mark each student as Present, Absent, Late, or Excused\n4. Click **Save Attendance**";
        }

        if (preg_match('/how do i|how to|where is|navigate/', $text)) {
            return $this->helpMessage($user);
        }

        if (preg_match('/my role|who am i|permissions/', $text)) {
            return $user->isAdmin()
                ? "You are logged in as **{$user->name}** with the **Admin** role. You can manage students, users, attendance, and system settings."
                : "You are logged in as **{$user->name}** with the **Guest** role. You can view students, attendance records, and manage your profile.";
        }

        return "I'm here to help with student records, attendance, and system navigation.\n\n".
            "Try asking:\n".
            "- How many students are registered?\n".
            "- What is today's attendance?\n".
            "- Find student Mohamed\n".
            "- How do I take attendance?\n\n".
            $this->helpMessage($user, false);
    }

    private function helpMessage(User $user, bool $includeGreeting = true): string
    {
        $greeting = $includeGreeting
            ? "Hello {$user->name}! I'm your **AI Assistant** for StudentReg.\n\n"
            : '';

        $items = [
            'View total students and recent registrations',
            'Check today\'s attendance statistics',
            'Search for student information',
            'Guide you through registration and attendance workflows',
        ];

        if ($user->isAdmin()) {
            $items[] = 'Explain admin features like user management';
        }

        return $greeting.
            "I can help you:\n".
            collect($items)->map(fn ($i) => "- {$i}")->implode("\n").
            "\n\nAsk me anything about the system!";
    }

    private function extractSearchTerm(string $text, array $prefixes): ?string
    {
        foreach ($prefixes as $prefix) {
            if (str_contains($text, $prefix)) {
                $term = trim(Str::after($text, $prefix));
                $term = trim($term, " ?.:\"'");

                return $term !== '' ? $term : null;
            }
        }

        return null;
    }
}
