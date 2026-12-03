<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function updateTheme(Request $request)
    {
        $slugs = [
            'arc', 'arc-eolstorm', 'arc-blueberry', 'arc-eggplant', 'arc-reversed',
            'oceanic', 'oceanic-reversed',
            'solarized-dark', 'solarized-light', 'solarized-reversed',

            'black-amethyst', 'black-amethyst-soft',
            'black-diamond', 'black-diamond-soft',
            'black-emerald', 'black-emerald-soft',
            'black-gold', 'black-gold-soft',
            'black-ruby', 'black-ruby-soft',

            'stained-purple', 'stained-blue',
            'vivid-purple', 'vivid-black', 'vivid-light',
            'monokai-terra', 'monokai-metallian', 'monokai-stone',
            'monokai-black', 'monokai-reversed',

            'coffee', 'coffee-reversed', 'coffee-cream',
            'earth', 'void', 'altica', 'classics-anthracite', 'classics-light',

            'feat-will', 'feat-gold-d-raynh', 'feat-gold-d-raynh-light',
            'feat-mellejulie', 'feat-mellejulie-light', 'feat-webdevcody',
            'surprising-eggplant', 'surprising-blueberry', 'surprising-watermelon',

            'hc-ebony', 'hc-midnightvoid', 'hc-flurry',
            'hc-wonderland-wood', 'hc-brewing-storm', 'hc-minuit',
            'hc-chocolate-espresso',

            'milkshake-raspberry', 'milkshake-blueberry', 'milkshake-mango',
            'milkshake-mint', 'milkshake-vanilla',
            'aquarelle-cymbidium', 'aquarelle-hydrangea', 'aquarelle-lilac',
            'themanopia', 'oled',
        ];

        $allowedThemes = array_map(
            fn(string $slug): string => 'bearded-theme-' . $slug,
            $slugs
        );

        $validated = $request->validate([
            'theme' => ['required', 'string', Rule::in($allowedThemes)],
        ]);

        $user = $request->user();
        $user->theme = $validated['theme'];
        $user->save();

        return redirect()->back();
    }
}
