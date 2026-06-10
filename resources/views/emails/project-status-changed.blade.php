<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: auto;">
    <h2 style="color: #10b981;">Project Status Updated</h2>
    <p>The status of project <strong>{{ $project->name }}</strong> has been updated.</p>
    <p>
        <strong>From:</strong> {{ ucfirst(str_replace('_', ' ', $oldStatus)) }}<br>
        <strong>To:</strong> {{ ucfirst(str_replace('_', ' ', $project->status)) }}
    </p>
    <a href="{{ url('/projects/' . $project->id) }}" style="background:#10b981; color:white; padding:10px 20px; text-decoration:none; border-radius:4px;">View Project</a>
</body>
</html>
