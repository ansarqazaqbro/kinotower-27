<?php

use App\Models\Admin;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('guest is redirected to admin login on users, reviews, and ratings management routes', function () {
    $user = User::firstOrFail();
    $film = Film::firstOrFail();
    $review = Review::firstOrFail();
    $rating = Rating::firstOrFail();

    $this->delete(route('admin.users.destroy', $user))->assertRedirect(route('admin.login'));
    $this->patch(route('admin.users.restore', $user))->assertRedirect(route('admin.login'));

    $this->get(route('admin.films.reviews.index', $film))->assertRedirect(route('admin.login'));
    $this->patch(route('admin.reviews.approved', $review))->assertRedirect(route('admin.login'));
    $this->delete(route('admin.reviews.destroy', $review))->assertRedirect(route('admin.login'));

    $this->get(route('admin.films.ratings.index', $film))->assertRedirect(route('admin.login'));
    $this->delete(route('admin.ratings.destroy', $rating))->assertRedirect(route('admin.login'));
});

test('authenticated admin can list, filter, soft delete, and restore users', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();
    $user = User::where('email', 'alikhan.nurlanov@example.kz')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.users.index'))
        ->assertStatus(200)
        ->assertSee('Алихан Нурланов')
        ->assertSee('Активен');

    $this->actingAs($admin, 'admin')
        ->from(route('admin.users.index'))
        ->delete(route('admin.users.destroy', $user))
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('success', 'Пользователь удалён');

    $this->assertSoftDeleted('users', ['id' => $user->id]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.users.index', ['status' => 'active']))
        ->assertStatus(200)
        ->assertDontSee('Алихан Нурланов');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.users.index', ['status' => 'trashed']))
        ->assertStatus(200)
        ->assertSee('Алихан Нурланов')
        ->assertSee('Восстановить');

    $this->actingAs($admin, 'admin')
        ->from(route('admin.users.index', ['status' => 'trashed']))
        ->patch(route('admin.users.restore', $user))
        ->assertRedirect(route('admin.users.index', ['status' => 'trashed']))
        ->assertSessionHas('success', 'Пользователь восстановлен');

    $this->assertNotSoftDeleted('users', ['id' => $user->id]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.users.index', ['status' => 'active']))
        ->assertStatus(200)
        ->assertSee('Алихан Нурланов');
});

test('authenticated admin can list all or film reviews, approve, and soft delete a review', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();
    $interstellar = Film::where('name', 'Интерстеллар')->firstOrFail();
    $brother = Film::where('name', 'Брат')->firstOrFail();
    $pendingReview = Review::where('film_id', $interstellar->id)
        ->where('is_approved', false)
        ->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.reviews.index'))
        ->assertStatus(200)
        ->assertSee('Список отзывов')
        ->assertSee('<ul class="pagination"', false);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.reviews.index', $interstellar))
        ->assertStatus(200)
        ->assertSee('Отзывы к фильму: Интерстеллар')
        ->assertSee($pendingReview->message)
        ->assertDontSee('Сергеем Бодровым');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.reviews.index', ['film_id' => $brother->id]))
        ->assertStatus(200)
        ->assertSee('Отзывы к фильму: Брат')
        ->assertSee('Сергеем Бодровым')
        ->assertDontSee($pendingReview->message);

    $this->actingAs($admin, 'admin')
        ->from(route('admin.films.reviews.index', $interstellar))
        ->patch(route('admin.reviews.approved', $pendingReview))
        ->assertRedirect(route('admin.films.reviews.index', $interstellar))
        ->assertSessionHas('success', 'Отзыв одобрен');

    expect($pendingReview->fresh()->is_approved)->toBeTrue();

    $this->actingAs($admin, 'admin')
        ->from(route('admin.films.reviews.index', $interstellar))
        ->delete(route('admin.reviews.destroy', $pendingReview))
        ->assertRedirect(route('admin.films.reviews.index', $interstellar))
        ->assertSessionHas('success', 'Отзыв удалён');

    $this->assertSoftDeleted('reviews', ['id' => $pendingReview->id]);
});

test('authenticated admin can list all or film ratings and delete a rating', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();
    $interstellar = Film::where('name', 'Интерстеллар')->firstOrFail();
    $brother = Film::where('name', 'Брат')->firstOrFail();
    $rating = Rating::where('film_id', $interstellar->id)->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.ratings.index'))
        ->assertStatus(200)
        ->assertSee('Список рейтингов')
        ->assertSee('<ul class="pagination"', false);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.ratings.index', $interstellar))
        ->assertStatus(200)
        ->assertSee('Оценки фильма: Интерстеллар')
        ->assertSee('Средняя:')
        ->assertDontSee('Данияр Сулейменов');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.ratings.index', ['film_id' => $brother->id]))
        ->assertStatus(200)
        ->assertSee('Оценки фильма: Брат')
        ->assertSee('Данияр Сулейменов');

    $this->actingAs($admin, 'admin')
        ->from(route('admin.films.ratings.index', $interstellar))
        ->delete(route('admin.ratings.destroy', $rating))
        ->assertRedirect(route('admin.films.ratings.index', $interstellar))
        ->assertSessionHas('success', 'Оценка удалена');

    $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
});