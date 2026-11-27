<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\CategoryFilm;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('guest visiting /admin is redirected to /admin/login', function () {
    $this->get('/admin')
        ->assertRedirect(route('admin.login'));
});

test('guest can view admin login page', function () {
    $this->get('/admin/login')
        ->assertStatus(200)
        ->assertSee('tower Admin')
        ->assertSee(route('admin.login.submit'));
});

test('admin cannot log in with wrong password', function () {
    $this->from('/admin/login')
        ->post('/admin/login', [
            'email' => 'admin@kinotower.loc',
            'password' => 'wrong-password',
        ])
        ->assertRedirect('/admin/login')
        ->assertSessionHasErrors('email');

    $this->assertGuest('admin');
});

test('seeded admin can log in with valid credentials', function () {
    $response = $this->post('/admin/login', [
        'email' => 'admin@kinotower.loc',
        'password' => 'admin123',
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticated('admin');
});

test('authenticated admin sees dashboard stats, categories, and countries', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->get('/admin')
        ->assertStatus(200)
        ->assertSee('Дашборд')
        ->assertSee('Боевик')
        ->assertSee('Супергероика')
        ->assertSee('Казахстан');
});

test('authenticated admin visiting /admin/login is redirected to /admin', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->get('/admin/login')
        ->assertRedirect(route('admin.dashboard'));
});

test('authenticated admin can log out', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->post('/admin/logout')
        ->assertRedirect(route('admin.login'));

    $this->assertGuest('admin');
});

test('all nine eloquent models and their relationships work cleanly', function () {
    $gender = Gender::factory()->create();
    $country = Country::factory()->create();
    $rootCategory = Category::factory()->create(['name' => 'Триллер']);
    $childCategory = Category::factory()->withParent($rootCategory)->create(['name' => 'Неонуар']);

    $user = User::factory()->create(['gender_id' => $gender->id]);
    $admin = Admin::factory()->create();

    $film = Film::create([
        'name' => 'Тестовый фильм',
        'country_id' => $country->id,
        'duration' => 135,
        'year_of_issue' => 2025,
        'age' => 16,
        'link_img' => 'https://example.com/poster.jpg',
        'link_kinopoisk' => 'https://www.kinopoisk.ru/film/1/',
        'link_video' => 'https://example.com/video.mp4',
    ]);

    $categoryFilm = CategoryFilm::create([
        'category_id' => $childCategory->id,
        'film_id' => $film->id,
    ]);

    $review = Review::create([
        'film_id' => $film->id,
        'user_id' => $user->id,
        'message' => 'Отличный фильм!',
        'is_approved' => 1,
    ]);

    $rating = Rating::create([
        'film_id' => $film->id,
        'user_id' => $user->id,
        'ball' => 9,
    ]);

    expect($gender->users)->toHaveCount(1)
        ->and($country->films)->toHaveCount(1)
        ->and($rootCategory->children)->toHaveCount(1)
        ->and($childCategory->parent->id)->toBe($rootCategory->id)
        ->and($childCategory->films)->toHaveCount(1)
        ->and($user->gender->id)->toBe($gender->id)
        ->and($user->reviews)->toHaveCount(1)
        ->and($user->ratings)->toHaveCount(1)
        ->and($film->country->id)->toBe($country->id)
        ->and($film->categories)->toHaveCount(1)
        ->and($film->reviews)->toHaveCount(1)
        ->and($film->ratings)->toHaveCount(1)
        ->and($categoryFilm->category->id)->toBe($childCategory->id)
        ->and($categoryFilm->film->id)->toBe($film->id)
        ->and($review->is_approved)->toBeTrue()
        ->and($review->film->id)->toBe($film->id)
        ->and($review->user->id)->toBe($user->id)
        ->and($rating->film->id)->toBe($film->id)
        ->and($rating->user->id)->toBe($user->id)
        ->and(Hash::check('password', $admin->password))->toBeTrue();
});
