<?php

namespace App\Http\Controllers;

class MealController extends Controller
{
    private function meals(): array
    {
        return [
            ['id' => 1, 'name' => 'مسخّن', 'category' => 'main', 'price' => 55, 'description' => 'خبز طابون مع دجاج وبصل وسماق وزيت زيتون.'],
            ['id' => 2, 'name' => 'مقلوبة', 'category' => 'main', 'price' => 60, 'description' => 'أرز مع دجاج وباذنجان تُقلب عند التقديم.'],
            ['id' => 3, 'name' => 'سلطة دقة غزاوية', 'category' => 'starter', 'price' => 15, 'description' => 'بندورة مهروسة مع فلفل حار وشبت وزيت زيتون.'],
            ['id' => 4, 'name' => 'حمص', 'category' => 'starter', 'price' => 18, 'description' => 'حمص ناعم بالطحينة والليمون.'],
            ['id' => 5, 'name' => 'ليمون بالنعنع', 'category' => 'drink', 'price' => 12, 'description' => 'عصير ليمون طازج مع أوراق النعنع.'],
        ];
    }

    public function index()
    {
        return view('meals.index', ['meals' => $this->meals()]);
    }

    public function category(string $name)
    {
        $meals = collect($this->meals())->where('category', $name)->values()->all();

        return view('meals.index', ['meals' => $meals]);
    }

    public function show(string $id)
    {
        $meal = collect($this->meals())->firstWhere('id', (int) $id);

        if (! $meal) {
            abort(404);
        }

        return view('meals.show', ['meal' => $meal]);
    }
}
