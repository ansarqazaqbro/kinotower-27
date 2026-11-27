<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('guest is redirected to admin login on country and category crud routes', function () {
    $country = Country::firstOrFail();
    $category = Category::firstOrFail();

    $this->get(route('admin.countries.index'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.countries.create'))->assertRedirect(route('admin.login'));
    $this->post(route('admin.countries.store'), ['name' => 'Норвегия'])->assertRedirect(route('admin.login'));
    $this->get(route('admin.countries.edit', $country))->assertRedirect(route('admin.login'));
    $this->put(route('admin.countries.update', $country), ['name' => 'Норвегия'])->assertRedirect(route('admin.login'));
    $this->delete(route('admin.countries.destroy', $country))->assertRedirect(route('admin.login'));

    $this->get(route('admin.categories.index'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.categories.create'))->assertRedirect(route('admin.login'));
    $this->post(route('admin.categories.store'), ['name' => 'Триллер'])->assertRedirect(route('admin.login'));
    $this->get(route('admin.categories.edit', $category))->assertRedirect(route('admin.login'));
    $this->put(route('admin.categories.update', $category), ['name' => 'Триллер'])->assertRedirect(route('admin.login'));
    $this->delete(route('admin.categories.destroy', $category))->assertRedirect(route('admin.login'));
});

test('authenticated admin can list, create, validate, update, and safely delete countries', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.countries.index'))
        ->assertStatus(200)
        ->assertSee('Казахстан')
        ->assertSee('Добавить страну');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.countries.create'))
        ->assertStatus(200)
        ->assertSee('Добавить страну');

    $this->actingAs($admin, 'admin')
        ->post(route('admin.countries.store'), ['name' => 'Норвегия'])
        ->assertRedirect(route('admin.countries.index'))
        ->assertSessionHas('success', 'Страна успешно добавлена');

    $this->assertDatabaseHas('countries', ['name' => 'Норвегия']);

    $this->actingAs($admin, 'admin')
        ->from(route('admin.countries.create'))
        ->post(route('admin.countries.store'), ['name' => ''])
        ->assertRedirect(route('admin.countries.create'))
        ->assertSessionHasErrors('name');

    $this->actingAs($admin, 'admin')
        ->from(route('admin.countries.create'))
        ->post(route('admin.countries.store'), ['name' => 'Норвегия'])
        ->assertRedirect(route('admin.countries.create'))
        ->assertSessionHasErrors('name');

    $country = Country::where('name', 'Норвегия')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.countries.edit', $country))
        ->assertStatus(200)
        ->assertSee('Редактировать страну')
        ->assertSee('Норвегия');

    $this->actingAs($admin, 'admin')
        ->put(route('admin.countries.update', $country), ['name' => 'Норвегия'])
        ->assertRedirect(route('admin.countries.index'))
        ->assertSessionHas('success', 'Страна успешно обновлена');

    $this->actingAs($admin, 'admin')
        ->from(route('admin.countries.edit', $country))
        ->put(route('admin.countries.update', $country), ['name' => 'Казахстан'])
        ->assertRedirect(route('admin.countries.edit', $country))
        ->assertSessionHasErrors('name');

    $this->actingAs($admin, 'admin')
        ->put(route('admin.countries.update', $country), ['name' => 'Швеция'])
        ->assertRedirect(route('admin.countries.index'))
        ->assertSessionHas('success', 'Страна успешно обновлена');

    $this->assertDatabaseHas('countries', ['id' => $country->id, 'name' => 'Швеция']);

    $countryWithFilms = Country::where('name', 'США')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->from(route('admin.countries.index'))
        ->delete(route('admin.countries.destroy', $countryWithFilms))
        ->assertRedirect(route('admin.countries.index'))
        ->assertSessionHas('error', 'Нельзя удалить страну, к которой привязаны фильмы');

    $this->assertDatabaseHas('countries', ['id' => $countryWithFilms->id]);

    $this->actingAs($admin, 'admin')
        ->delete(route('admin.countries.destroy', $country))
        ->assertRedirect(route('admin.countries.index'))
        ->assertSessionHas('success', 'Страна удалена');

    $this->assertDatabaseMissing('countries', ['id' => $country->id]);
});

test('authenticated admin can list with bootstrap4 pagination, create, edit, and soft delete categories', function () {
    $admin = Admin::where('email', 'admin@kinotower.loc')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.categories.index'))
        ->assertStatus(200)
        ->assertSee('Добавить жанр')
        ->assertSee('<ul class="pagination"', false)
        ->assertDontSee('w-5 h-5', false);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.categories.index', ['page' => 2]))
        ->assertStatus(200)
        ->assertSee('Боевик');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.categories.create'))
        ->assertStatus(200)
        ->assertSee('— Без родителя —');

    $this->actingAs($admin, 'admin')
        ->post(route('admin.categories.store'), [
            'name' => 'Триллер',
            'parent_id' => null,
        ])
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('success', 'Жанр успешно добавлен');

    $rootCategory = Category::where('name', 'Триллер')->firstOrFail();
    expect($rootCategory->parent_id)->toBeNull();

    $this->actingAs($admin, 'admin')
        ->post(route('admin.categories.store'), [
            'name' => 'Неонуар',
            'parent_id' => $rootCategory->id,
        ])
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('success', 'Жанр успешно добавлен');

    $childCategory = Category::where('name', 'Неонуар')->firstOrFail();
    expect($childCategory->parent_id)->toBe($rootCategory->id);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.categories.edit', $childCategory))
        ->assertStatus(200)
        ->assertSee('Редактировать жанр')
        ->assertDontSee('<option value="' . $childCategory->id . '"', false);

    $this->actingAs($admin, 'admin')
        ->from(route('admin.categories.edit', $childCategory))
        ->put(route('admin.categories.update', $childCategory), [
            'name' => 'Неонуар',
            'parent_id' => $childCategory->id,
        ])
        ->assertRedirect(route('admin.categories.edit', $childCategory))
        ->assertSessionHasErrors('parent_id');

    $drama = Category::where('name', 'Драма')->firstOrFail();

    $this->actingAs($admin, 'admin')
        ->put(route('admin.categories.update', $childCategory), [
            'name' => 'Психологический триллер',
            'parent_id' => $drama->id,
        ])
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('success', 'Жанр успешно обновлён');

    $this->assertDatabaseHas('categories', [
        'id' => $childCategory->id,
        'name' => 'Психологический триллер',
        'parent_id' => $drama->id,
    ]);

    $this->actingAs($admin, 'admin')
        ->delete(route('admin.categories.destroy', $childCategory))
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('success', 'Жанр удалён');

    $this->assertSoftDeleted('categories', ['id' => $childCategory->id]);
});
