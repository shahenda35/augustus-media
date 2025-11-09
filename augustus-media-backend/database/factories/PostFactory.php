<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\User;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post> */
class PostFactory extends Factory
{
    protected $model = \App\Models\Post::class;

    public function definition()
    {
        $titles = [
            'Breaking: New Technology Revolutionizes Healthcare Industry',
            'Global Climate Summit Reaches Historic Agreement',
            'Stock Market Surges to Record Highs This Quarter',
            'Scientists Discover Breakthrough in Renewable Energy',
            'Major Sports Event Draws Millions of Viewers Worldwide',
            'Education Reform Bill Passes in Senate Vote',
            'Tech Giant Announces Revolutionary AI Platform',
            'Archaeological Discovery Rewrites Ancient History',
            'Economic Growth Exceeds Expectations This Year',
            'Space Mission Successfully Launches to Mars',
            'New Medical Treatment Shows Promising Results',
            'Environmental Protection Act Gains Bipartisan Support',
            'Innovation in Transportation Changes City Planning',
            'Cultural Festival Celebrates Diversity and Unity',
            'Research Reveals New Insights into Human Behavior'
        ];

        $shortDescriptions = [
            'In a groundbreaking development that could reshape the industry, experts are optimistic about the potential impact.',
            'This milestone achievement represents years of collaboration and dedication from teams around the world.',
            'The announcement has generated significant interest from investors and analysts across multiple sectors.',
            'Early results demonstrate exceptional promise, with researchers planning expanded trials next year.',
            'Community leaders and stakeholders have expressed strong support for this important initiative.',
            'The comprehensive approach addresses multiple challenges while providing sustainable solutions for the future.',
            'Industry experts believe this could mark a turning point in how we approach complex problems.',
            'The innovative methodology combines cutting-edge technology with time-tested principles.',
            'Preliminary findings suggest this could have far-reaching implications for society as a whole.',
            'The collaborative effort brings together expertise from various fields to tackle pressing issues.'
        ];

        $contents = [
            'This remarkable development has captured the attention of experts worldwide. The comprehensive approach addresses multiple challenges while providing innovative solutions that could benefit countless people. Researchers have spent years developing this breakthrough, working tirelessly to ensure its effectiveness and safety. The results exceed initial expectations and demonstrate significant potential for positive impact. Industry leaders have expressed enthusiasm about the possibilities this creates for future advancement. The implications extend far beyond the immediate applications, potentially opening new avenues for research and development. Stakeholders from various sectors have shown strong interest in supporting further exploration of these promising findings.',
            
            'The announcement marks a significant milestone in ongoing efforts to address critical challenges facing our society today. Through careful planning and strategic implementation, teams have achieved what many thought was impossible just a few years ago. The comprehensive framework developed through this initiative provides a solid foundation for continued progress and expansion. Collaboration between diverse groups has proven essential to the success of this endeavor. The positive response from the community highlights the importance of this work and its potential to create lasting change. Moving forward, organizers are optimistic about building on this momentum to achieve even greater results.',
            
            'Expert analysis reveals that this development could fundamentally change how we approach complex problems in the coming years. The innovative methodology combines proven strategies with cutting-edge techniques to deliver exceptional results. Preliminary data suggests that the benefits extend across multiple areas, creating opportunities for widespread improvement. Stakeholders have praised the thorough approach taken to ensure quality and effectiveness throughout the process. The success of this initiative demonstrates the power of dedicated teamwork and strategic planning. As implementation continues, researchers remain committed to monitoring progress and making adjustments as needed to maximize positive outcomes.',
        ];

        $title = fake()->randomElement($titles);
        $published = fake()->boolean(70);
        $publishedAt = $published ? fake()->dateTimeBetween('-30 days', 'now') : null;

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1, 9999),
            'short_description' => fake()->randomElement($shortDescriptions),
            'content' => fake()->randomElement($contents),
            'image' => null,
            'status' => $published ? 'published' : 'draft',
            'published_at' => $publishedAt,
            'views' => fake()->numberBetween(0, 5000),
            'user_id' => User::factory()
        ];
    }
}
