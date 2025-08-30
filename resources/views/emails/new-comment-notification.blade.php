<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Comment Notification</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            background-color: #f8fafc;
            padding: 20px;
        }
        .email-container {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 300;
        }
        .content {
            padding: 30px;
        }
        .post-info {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .post-title {
            font-size: 20px;
            font-weight: 600;
            color: #2d3748;
            margin: 0 0 10px 0;
        }
        .comment-box {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }
        .comment-content {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 15px;
            margin: 10px 0;
            font-style: italic;
            color: #4a5568;
        }
        .commenter-info {
            display: flex;
            align-items: center;
            margin: 15px 0;
        }
        .commenter-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #667eea;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-weight: bold;
        }
        .commenter-details h3 {
            margin: 0;
            color: #2d3748;
        }
        .commenter-details p {
            margin: 5px 0 0 0;
            color: #718096;
            font-size: 14px;
        }
        .action-buttons {
            margin: 30px 0;
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 0 10px 10px 0;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: #48bb78;
            color: white;
        }
        .btn-primary:hover {
            background: #38a169;
        }
        .btn-secondary {
            background: #667eea;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a67d8;
        }
        .btn-outline {
            background: transparent;
            color: #667eea;
            border: 2px solid #667eea;
        }
        .btn-outline:hover {
            background: #667eea;
            color: white;
        }
        .stats {
            display: flex;
            justify-content: space-around;
            background: #f7fafc;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .stat {
            text-align: center;
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            font-size: 12px;
            color: #718096;
            text-transform: uppercase;
        }
        .footer {
            background: #edf2f7;
            padding: 20px;
            text-align: center;
            color: #718096;
            font-size: 14px;
        }
        .timestamp {
            color: #a0aec0;
            font-size: 14px;
            margin-top: 10px;
        }
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            .content {
                padding: 20px;
            }
            .btn {
                display: block;
                margin: 10px 0;
            }
            .stats {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>💬 New Comment Notification</h1>
            <p>A new comment is awaiting your approval</p>
        </div>

        <div class="content">
            <div class="post-info">
                <div class="post-title">{{ $post->title }}</div>
                <p><strong>Category:</strong> {{ $post->category->name }}</p>
                <p><strong>Author:</strong> {{ $post->author->name }}</p>
                <div class="timestamp">
                    Published: {{ $post->published_at->format('F j, Y \a\t g:i A') }}
                </div>
            </div>

            <div class="comment-box">
                <h3 style="margin-top: 0; color: #e53e3e;">⏳ Comment Awaiting Approval</h3>
                
                <div class="commenter-info">
                    <div class="commenter-avatar">
                        {{ strtoupper(substr($commenter->name, 0, 1)) }}
                    </div>
                    <div class="commenter-details">
                        <h3>{{ $commenter->name }}</h3>
                        <p>{{ $commenter->email }}</p>
                        <p>Submitted: {{ $comment->created_at->format('F j, Y \a\t g:i A') }}</p>
                    </div>
                </div>

                <div class="comment-content">
                    "{{ $comment->content }}"
                </div>

                @if($comment->parent_id)
                    <p><strong>📝 Reply to:</strong> Comment #{{ $comment->parent_id }}</p>
                @endif
            </div>

            <div class="stats">
                <div class="stat">
                    <div class="stat-number">{{ $post->comments()->approved()->count() }}</div>
                    <div class="stat-label">Approved Comments</div>
                </div>
                <div class="stat">
                    <div class="stat-number">{{ $post->comments()->where('is_approved', false)->count() }}</div>
                    <div class="stat-label">Pending Comments</div>
                </div>
                <div class="stat">
                    <div class="stat-number">{{ number_format($post->views_count) }}</div>
                    <div class="stat-label">Total Views</div>
                </div>
            </div>

            <div class="action-buttons">
                <a href="{{ $approveUrl }}" class="btn btn-primary">✅ Approve Comment</a>
                <a href="{{ $adminUrl }}" class="btn btn-secondary">📋 Manage All Comments</a>
                <a href="{{ $postUrl }}" class="btn btn-outline">👁️ View Post</a>
            </div>

            <div style="background: #f0fff4; border: 1px solid #c6f6d5; border-radius: 6px; padding: 15px; margin-top: 20px;">
                <p style="margin: 0; color: #22543d;"><strong>💡 Quick Actions:</strong></p>
                <ul style="margin: 10px 0; color: #22543d;">
                    <li>Click "Approve Comment" to approve and publish this comment immediately</li>
                    <li>Visit "Manage All Comments" to moderate multiple comments at once</li>
                    <li>Check "View Post" to see the comment in context</li>
                </ul>
            </div>
        </div>

        <div class="footer">
            <p><strong>Blogistry - Powered By Vampior Designs</strong></p>
            <p>This is an automated notification. Please do not reply to this email.</p>
            <p>Admin Panel: <a href="{{ url('/admin') }}" style="color: #667eea;">{{ url('/admin') }}</a></p>
        </div>
    </div>
</body>
</html>