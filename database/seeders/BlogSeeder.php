<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Bookmark;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class, // Make sure roles exist first
        ]);

        // Create users with specific roles
        $this->createUsers();
        
        // Create categories
        $this->createCategories();
        
        // Create tags
        $this->createTags();
        
        // Create posts
        $this->createPosts();
        
        // Create comments
        $this->createComments();
        
        // Create likes and bookmarks
        $this->createLikesAndBookmarks();
    }

    private function createUsers()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@blogsite.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Create editor users
        $editor1 = User::create([
            'name' => 'John Editor',
            'email' => 'editor1@blogsite.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $editor1->assignRole('editor');

        $editor2 = User::create([
            'name' => 'Jane Writer',
            'email' => 'editor2@blogsite.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $editor2->assignRole('editor');

        // Create reader users
        $reader1 = User::create([
            'name' => 'Reader One',
            'email' => 'reader1@blogsite.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $reader1->assignRole('reader');

        $reader2 = User::create([
            'name' => 'Reader Two',
            'email' => 'reader2@blogsite.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $reader2->assignRole('reader');

        // Create OAuth user example
        $oauthUser = User::create([
            'name' => 'OAuth User',
            'email' => 'oauth@example.com',
            'provider' => 'google',
            'provider_id' => '1234567890',
            'avatar' => 'https://via.placeholder.com/150',
            'email_verified_at' => now(),
        ]);
        $oauthUser->assignRole('reader');
    }

    private function createCategories()
    {
        $categories = [
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => 'Latest tech news, reviews, and insights',
                'meta_title' => 'Technology Articles',
                'meta_description' => 'Read the latest technology articles and insights',
            ],
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Web development tutorials, tips, and best practices',
                'meta_title' => 'Web Development',
                'meta_description' => 'Learn web development with our tutorials and guides',
            ],
            [
                'name' => 'Laravel',
                'slug' => 'laravel',
                'description' => 'Laravel framework tutorials and updates',
                'meta_title' => 'Laravel Articles',
                'meta_description' => 'Master Laravel framework with our comprehensive guides',
            ],
            [
                'name' => 'JavaScript',
                'slug' => 'javascript',
                'description' => 'JavaScript programming tutorials and examples',
                'meta_title' => 'JavaScript',
                'meta_description' => 'Learn JavaScript programming with practical examples',
            ],
            [
                'name' => 'Design',
                'slug' => 'design',
                'description' => 'UI/UX design trends and tutorials',
                'meta_title' => 'Design Articles',
                'meta_description' => 'Discover the latest design trends and tutorials',
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }
    }

    private function createTags()
    {
        $tags = [
            ['name' => 'PHP', 'slug' => 'php', 'color' => '#777BB4'],
            ['name' => 'Laravel', 'slug' => 'laravel', 'color' => '#FF2D20'],
            ['name' => 'JavaScript', 'slug' => 'javascript', 'color' => '#F7DF1E'],
            ['name' => 'React', 'slug' => 'react', 'color' => '#61DAFB'],
            ['name' => 'Vue.js', 'slug' => 'vuejs', 'color' => '#4FC08D'],
            ['name' => 'Node.js', 'slug' => 'nodejs', 'color' => '#339933'],
            ['name' => 'CSS', 'slug' => 'css', 'color' => '#1572B6'],
            ['name' => 'HTML', 'slug' => 'html', 'color' => '#E34F26'],
            ['name' => 'MySQL', 'slug' => 'mysql', 'color' => '#4479A1'],
            ['name' => 'API', 'slug' => 'api', 'color' => '#FF6B35'],
            ['name' => 'Tutorial', 'slug' => 'tutorial', 'color' => '#28A745'],
            ['name' => 'Tips', 'slug' => 'tips', 'color' => '#17A2B8'],
            ['name' => 'Best Practices', 'slug' => 'best-practices', 'color' => '#6F42C1'],
            ['name' => 'Performance', 'slug' => 'performance', 'color' => '#FD7E14'],
            ['name' => 'Security', 'slug' => 'security', 'color' => '#DC3545'],
        ];

        foreach ($tags as $tagData) {
            Tag::create($tagData);
        }
    }

    private function createPosts()
    {
        $users = User::role(['admin', 'editor'])->get();
        $categories = Category::all();
        $tags = Tag::all();

        $posts = [
            [
                'title' => 'Getting Started with Laravel 10',
                'excerpt' => 'Learn the basics of Laravel 10 and start building amazing web applications.',
                'content' => $this->getLongContent('Laravel 10'),
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Modern JavaScript ES6+ Features',
                'excerpt' => 'Explore the latest JavaScript features that will make your code more efficient.',
                'content' => $this->getLongContent('JavaScript'),
                'status' => 'published',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Building REST APIs with Laravel',
                'excerpt' => 'Complete guide to creating robust REST APIs using Laravel framework.',
                'content' => $this->getLongContent('REST APIs'),
                'status' => 'published',
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'CSS Grid vs Flexbox: When to Use What',
                'excerpt' => 'Understanding the differences between CSS Grid and Flexbox and when to use each.',
                'content' => $this->getLongContent('CSS Layout'),
                'status' => 'published',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Database Optimization Tips for Laravel',
                'excerpt' => 'Improve your Laravel application performance with these database optimization techniques.',
                'content' => $this->getLongContent('Database Optimization'),
                'status' => 'draft',
                'published_at' => null,
            ],
            [
                'title' => 'React Hooks: A Complete Guide',
                'excerpt' => 'Master React Hooks and build more efficient functional components.',
                'content' => $this->getLongContent('React Hooks'),
                'status' => 'published',
                'published_at' => now()->subDays(1),
            ],
        ];

        foreach ($posts as $index => $postData) {
            $post = Post::create([
                'title' => $postData['title'],
                'slug' => Str::slug($postData['title']),
                'excerpt' => $postData['excerpt'],
                'content' => $postData['content'],
                'status' => $postData['status'],
                'published_at' => $postData['published_at'],
                'views_count' => rand(50, 1000),
                'user_id' => $users->random()->id,
                'category_id' => $categories->random()->id,
                'meta_title' => $postData['title'],
                'meta_description' => $postData['excerpt'],
            ]);

            // Attach random tags to each post
            $post->tags()->attach($tags->random(rand(2, 5))->pluck('id'));
        }
    }

    private function createComments()
    {
        $users = User::all();
        $posts = Post::published()->get();

        $comments = [
            'Great article! Thanks for sharing.',
            'This is really helpful, I learned a lot.',
            'Could you provide more examples?',
            'Excellent explanation, very clear.',
            'I have a question about this approach.',
            'This solved my problem, thank you!',
            'Interesting perspective, never thought of it this way.',
            'Looking forward to more content like this.',
            'Can you write a follow-up article?',
            'This is exactly what I was looking for.',
        ];

        foreach ($posts as $post) {
            $commentCount = rand(2, 8);
            
            for ($i = 0; $i < $commentCount; $i++) {
                $comment = Comment::create([
                    'content' => $comments[array_rand($comments)],
                    'is_approved' => rand(0, 10) > 2, // 80% approved
                    'user_id' => $users->random()->id,
                    'post_id' => $post->id,
                ]);

                // Sometimes add replies
                if (rand(0, 10) > 7) {
                    Comment::create([
                        'content' => 'Thanks for your comment! ' . $comments[array_rand($comments)],
                        'is_approved' => true,
                        'user_id' => $post->user_id, // Author replies
                        'post_id' => $post->id,
                        'parent_id' => $comment->id,
                    ]);
                }
            }
        }
    }

    private function createLikesAndBookmarks()
    {
        $users = User::all();
        $posts = Post::published()->get();

        foreach ($users as $user) {
            // Each user likes random posts
            $postsToLike = $posts->random(rand(1, 5));
            
            foreach ($postsToLike as $post) {
                Like::create([
                    'user_id' => $user->id,
                    'post_id' => $post->id,
                ]);
            }

            // Each user bookmarks random posts
            $postsToBookmark = $posts->random(rand(0, 3));
            
            foreach ($postsToBookmark as $post) {
                // Avoid duplicate bookmarks
                if (!Bookmark::where('user_id', $user->id)->where('post_id', $post->id)->exists()) {
                    Bookmark::create([
                        'user_id' => $user->id,
                        'post_id' => $post->id,
                    ]);
                }
            }
        }
    }

    private function getLongContent($topic)
    {
        return "<p>This is a comprehensive article about {$topic}. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>

        <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>

        <h2>Key Points to Remember</h2>

        <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.</p>

        <ul>
        <li>First important point about {$topic}</li>
        <li>Second key concept to understand</li>
        <li>Third essential element</li>
        <li>Fourth critical aspect</li>
        </ul>

        <p>Totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit.</p>

        <h3>Advanced Techniques</h3>

        <p>Sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit.</p>

        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident.</p>

        <h2>Conclusion</h2>

        <p>In conclusion, mastering {$topic} requires practice, patience, and continuous learning. The concepts discussed in this article provide a solid foundation for further exploration.</p>";
    }
}