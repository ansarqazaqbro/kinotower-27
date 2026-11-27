<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\CategoryFilm;
use App\Models\Country;
use App\Models\Film;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('guest is redirected to admin login on film and film category routes', function () {
    $film = Film::firstOrFail();
    $category = Category::firstOrFail();

    $this->get(route('admin.films.index'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.films.create'))->assertRedirect(route('admin.login'));
    $this->post(route('admin.films.store'), [])->assertRedirect(route('admin.login'));
    $this->get(route('admin.films.edit', $film))->assertRedirect(route('admin.login'));
    $this->put(route('admin.films.update', $film), [])->assertRedirect(route('admin.login'));
    $this->delete(route('admin.films.destroy', $film))->assertRedirect(route('admin.login'));

    $this->get(route('admin.films.categories.index', $film))->assertRedirect(route('admin.login'));
    $this->get(route('admin.films.categories.create', $film))->assertRedirect(route('admin.login'));
    $this->post(route('admin.films.categories.store', $film), [])->assertRedirect(route('admin.login'));
    $this->delete(route('admin.films.categories.destroy', [$film, $category]))->assertRedirect(route('admin.login'));
});

test('authenticated admin can view paginated films and filter by country, category, and search', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();
    $usa = Country::where('name', 'США')->firstOrFail();
    $anime = Category::where('name', 'Аниме')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.index'))
        ->assertStatus(200)
        ->assertSee('Добавить фильм')
        ->assertSee('Брат')
        ->assertSee('<ul class="pagination"', false)
        ->assertDontSee('w-5 h-5', false);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.index', ['page' => 2]))
        ->assertStatus(200)
        ->assertSee('Интерстеллар');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.index', ['country_id' => $usa->id]))
        ->assertStatus(200)
        ->assertSee('Криминальное чтиво')
        ->assertDontSee('Брат')
        ->assertDontSee('Паразиты')
        ->assertSee('country_id=' . $usa->id, false);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.index', ['country_id' => $usa->id, 'page' => 2]))
        ->assertStatus(200)
        ->assertSee('Интерстеллар')
        ->assertDontSee('Брат');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.index', ['category_id' => $anime->id]))
        ->assertStatus(200)
        ->assertSee('Унесённые призраками')
        ->assertDontSee('Брат');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.index', ['search' => 'Паразит']))
        ->assertStatus(200)
        ->assertSee('Паразиты')
        ->assertDontSee('Брат');
});

test('authenticated admin can create, validate, edit, and soft delete films', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();
    $kazakhstan = Country::where('name', 'Казахстан')->firstOrFail();
    $russia = Country::where('name', 'Россия')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.create'))
        ->assertStatus(200)
        ->assertSee('Добавить фильм');

    $this->actingAs($admin, 'admin')
        ->from(route('admin.films.create'))
        ->post(route('admin.films.store'), [
            'name' => '',
            'country_id' => $kazakhstan->id,
            'duration' => 0,
            'year_of_issue' => 1800,
            'age' => 300,
            'link_video' => '',
        ])
        ->assertRedirect(route('admin.films.create'))
        ->assertSessionHasErrors(['name', 'duration', 'year_of_issue', 'age', 'link_video']);

    $this->actingAs($admin, 'admin')
        ->post(route('admin.films.store'), [
            'name' => 'Томирис',
            'country_id' => $kazakhstan->id,
            'duration' => 156,
            'year_of_issue' => 2019,
            'age' => 16,
            'link_img' => '/images/posters/tomiris.svg',
            'link_kinopoisk' => 'https://www.kinopoisk.ru/film/111111/',
            'link_video' => 'https://example.com/tomiris.mp4',
        ])
        ->assertRedirect(route('admin.films.index'))
        ->assertSessionHas('success', 'Фильм успешно добавлен');

    $this->assertDatabaseHas('films', [
        'name' => 'Томирис',
        'country_id' => $kazakhstan->id,
        'duration' => 156,
        'year_of_issue' => 2019,
        'age' => 16,
    ]);

    $film = Film::where('name', 'Томирис')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.index'))
        ->assertStatus(200)
        ->assertSee('Томирис');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.edit', $film))
        ->assertStatus(200)
        ->assertSee('Редактировать фильм')
        ->assertSee('Томирис');

    $this->actingAs($admin, 'admin')
        ->put(route('admin.films.update', $film), [
            'name' => 'Томирис (Режиссёрская версия)',
            'country_id' => $russia->id,
            'duration' => 170,
            'year_of_issue' => 2020,
            'age' => 18,
            'link_img' => '',
            'link_kinopoisk' => '',
            'link_video' => 'https://example.com/tomiris-dc.mp4',
        ])
        ->assertRedirect(route('admin.films.index'))
        ->assertSessionHas('success', 'Фильм успешно обновлён');

    $this->assertDatabaseHas('films', [
        'id' => $film->id,
        'name' => 'Томирис (Режиссёрская версия)',
        'country_id' => $russia->id,
        'duration' => 170,
        'year_of_issue' => 2020,
        'age' => 18,
    ]);

    $this->actingAs($admin, 'admin')
        ->delete(route('admin.films.destroy', $film))
        ->assertRedirect(route('admin.films.index'))
        ->assertSessionHas('success', 'Фильм удалён');

    $this->assertSoftDeleted('films', ['id' => $film->id]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.index'))
        ->assertStatus(200)
        ->assertDontSee('Томирис (Режиссёрская версия)');
});

test('authenticated admin can view, add without duplicates, and remove film categories', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();
    $film = Film::where('name', 'Оппенгеймер')->firstOrFail();
    $drama = Category::where('name', 'Драма')->firstOrFail();
    $biography = Category::where('name', 'Биография')->firstOrFail();
    $detective = Category::where('name', 'Детектив')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.categories.index', $film))
        ->assertStatus(200)
        ->assertSee('Жанры фильма: Оппенгеймер')
        ->assertSee($drama->name)
        ->assertSee($biography->name);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.categories.create', $film))
        ->assertStatus(200)
        ->assertSee('Добавить жанр к фильму: Оппенгеймер')
        ->assertDontSee('<option value="' . $drama->id . '"', false)
        ->assertDontSee('<option value="' . $biography->id . '"', false)
        ->assertSee('<option value="' . $detective->id . '"', false);

    $this->actingAs($admin, 'admin')
        ->from(route('admin.films.categories.create', $film))
        ->post(route('admin.films.categories.store', $film), [
            'category_id' => 999999,
        ])
        ->assertRedirect(route('admin.films.categories.create', $film))
        ->assertSessionHasErrors('category_id');

    $this->actingAs($admin, 'admin')
        ->post(route('admin.films.categories.store', $film), [
            'category_id' => $detective->id,
        ])
        ->assertRedirect(route('admin.films.categories.index', $film))
        ->assertSessionHas('success', 'Жанр добавлен к фильму');

    $this->assertDatabaseHas('category_films', [
        'film_id' => $film->id,
        'category_id' => $detective->id,
    ]);

    // Повторное добавление того же жанра не создаёт дубль
    $this->actingAs($admin, 'admin')
        ->post(route('admin.films.categories.store', $film), [
            'category_id' => $detective->id,
        ])
        ->assertRedirect(route('admin.films.categories.index', $film));

    expect(
        CategoryFilm::where('film_id', $film->id)
            ->where('category_id', $detective->id)
            ->count()
    )->toBe(1);

    $this->actingAs($admin, 'admin')
        ->delete(route('admin.films.categories.destroy', [$film, $detective]))
        ->assertRedirect(route('admin.films.categories.index', $film))
        ->assertSessionHas('success', 'Жанр удалён у фильма');

    $this->assertDatabaseMissing('category_films', [
        'film_id' => $film->id,
        'category_id' => $detective->id,
    ]);

    // Если все жанры уже привязаны — отображается уведомление
    $film->categories()->sync(Category::pluck('id'));

    $this->actingAs($admin, 'admin')
        ->get(route('admin.films.categories.create', $film))
        ->assertStatus(200)
        ->assertSee('Все доступные жанры уже привязаны к этому фильму.');
});
