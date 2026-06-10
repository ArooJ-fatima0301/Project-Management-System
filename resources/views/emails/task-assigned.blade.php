<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: auto;">
    <h2 style="color: #3b82f6;">New Task Assigned</h2>
    <p>Hello {{ $task->assignee->name }},</p>
    <p>A new task has been assigned to you:</p>
    <table style="width:100%; border-collapse: collapse;">
        <tr>
            <td style="padding:8px; background:#f3f4f6; font-weight:bold;">Task</td>
            <td style="padding:8px;">{{ $task->title }}</td>
        </tr>
        <tr>
            <td style="padding:8px; background:#f3f4f6; font-weight:bold;">Project</td>
            <td style="padding:8px;">{{ $task->project->name }}</td>
        </tr>
        <tr>
            <td style="padding:8px; background:#f3f4f6; font-weight:bold;">Priority</td>
            <td style="padding:8px;">{{ ucfirst($task->priority) }}</td>
        </tr>
        <tr>
            <td style="padding:8px; background:#f3f4f6; font-weight:bold;">Due Date</td>
            <td style="padding:8px;">{{ $task->due_date->format('d M Y') }}</td>
        </tr>
    </table>
    <p>Please log in to view the task details.</p>
    <a href="{{ url('/tasks/' . $task->id) }}" style="background:#3b82f6; color:white; padding:10px 20px; text-decoration:none; border-radius:4px;">View Task</a>
</body>
</html>
