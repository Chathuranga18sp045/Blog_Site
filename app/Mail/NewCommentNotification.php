<?php

namespace App\Mail;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewCommentNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $comment;
    public $post;
    public $commenter;

    /**
     * Create a new message instance.
     */
    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
        $this->post = $comment->post;
        $this->commenter = $comment->user;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Comment Awaiting Approval - ' . $this->post->title,
            from: config('mail.from.address'),
            replyTo: $this->commenter->email,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            html: 'emails.new-comment-notification',
            text: 'emails.new-comment-notification-text',
            with: [
                'comment' => $this->comment,
                'post' => $this->post,
                'commenter' => $this->commenter,
                'adminUrl' => url('/admin/comments'),
                'postUrl' => route('blog.show', $this->post->slug),
                'approveUrl' => url('/admin/comments/' . $this->comment->id . '/approve'),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}