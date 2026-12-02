<?php

namespace App\Support;

class FoodCatalog
{
    public static function all(): array
    {
        return array_merge(self::breakfast(), self::lunchAndDinner());
    }

    public static function breakfast(): array
    {
        return [
            ['title' => 'Cantonese Congee (Century Egg & Pork Congee; Pork Offal Congee; Sliced Fish Congee)', 'meal_type' => 'breakfast', 'cuisine' => 'Chinese & Hong Kong', 'budget' => 12.00, 'servings' => 3, 'notes' => 'Served with fried dough sticks.', 'shopping_items' => ['rice', 'century egg', 'pork', 'fish slices', 'ginger', 'scallion']],
            ['title' => 'Fried Dough Sticks (You Tiao) & Soy Milk', 'meal_type' => 'breakfast', 'cuisine' => 'Chinese & Hong Kong', 'budget' => 6.00, 'servings' => 2, 'notes' => 'Choose sweet or savory soy milk.', 'shopping_items' => ['dough', 'flour', 'soybeans', 'sugar', 'salt']],
            ['title' => 'Steamed Rice Noodle Rolls (Cheung Fun) & Sesame Balls (Jin Deui)', 'meal_type' => 'breakfast', 'cuisine' => 'Chinese & Hong Kong', 'budget' => 14.00, 'servings' => 3, 'notes' => 'Dim sum shop breakfast.', 'shopping_items' => ['rice flour', 'sesame seeds', 'glutinous rice flour', 'sweet filling']],
            ['title' => 'Hong Kong Cafe Breakfast Combo', 'meal_type' => 'breakfast', 'cuisine' => 'Hong Kong', 'budget' => 15.00, 'servings' => 2, 'notes' => 'Noodles, eggs, toast, and milk tea.', 'shopping_items' => ['instant noodles', 'ham', 'eggs', 'toast', 'milk tea']],
            ['title' => 'Satay Beef Instant Noodles', 'meal_type' => 'breakfast', 'cuisine' => 'Hong Kong', 'budget' => 9.00, 'servings' => 2, 'notes' => 'Quick satay-flavour breakfast.', 'shopping_items' => ['instant noodles', 'beef', 'satay sauce', 'onion']],
            ['title' => 'Ham & Macaroni in Broth with Fried Eggs & Buttered Toast', 'meal_type' => 'breakfast', 'cuisine' => 'Hong Kong', 'budget' => 13.00, 'servings' => 2, 'notes' => 'Classic cafe-style breakfast.', 'shopping_items' => ['macaroni', 'ham', 'eggs', 'bread', 'butter']],
            ['title' => 'Hong Kong-Style Milk Tea & Yuanyang (Coffee-Tea Mix)', 'meal_type' => 'breakfast', 'cuisine' => 'Hong Kong', 'budget' => 7.00, 'servings' => 2, 'notes' => 'Hot or iced drinks.', 'shopping_items' => ['black tea', 'coffee', 'evaporated milk', 'sugar']],
            ['title' => 'Savory Chinese Crepe (Jianbing) & Steamed Buns (Baozi)', 'meal_type' => 'breakfast', 'cuisine' => 'Chinese', 'budget' => 11.00, 'servings' => 3, 'notes' => 'Popular in food courts.', 'shopping_items' => ['crepe batter', 'egg', 'scallion', 'flour', 'bun filling']],
            ['title' => 'Bubur Ayam', 'meal_type' => 'breakfast', 'cuisine' => 'Indonesian', 'budget' => 10.00, 'servings' => 3, 'notes' => 'Savory chicken congee with toppings.', 'shopping_items' => ['rice', 'chicken breast', 'fried shallots', 'peanuts', 'sweet soy sauce']],
            ['title' => 'Nasi Uduk', 'meal_type' => 'breakfast', 'cuisine' => 'Indonesian', 'budget' => 16.00, 'servings' => 4, 'notes' => 'Coconut rice with egg and tempeh.', 'shopping_items' => ['rice', 'coconut milk', 'lemongrass', 'pandan leaf', 'egg', 'tempeh', 'sambal']],
            ['title' => 'Nasi Kuning', 'meal_type' => 'breakfast', 'cuisine' => 'Indonesian', 'budget' => 17.00, 'servings' => 4, 'notes' => 'Golden turmeric rice platter.', 'shopping_items' => ['rice', 'turmeric powder', 'coconut milk', 'shredded beef', 'egg sheet', 'shrimp crackers']],
            ['title' => 'Dadar Gulung with Kopi Tubruk', 'meal_type' => 'breakfast', 'cuisine' => 'Indonesian', 'budget' => 8.00, 'servings' => 2, 'notes' => 'Pandan coconut crescent with coffee.', 'shopping_items' => ['pandan leaf', 'coconut', 'palm sugar', 'flour', 'coffee']],
            ['title' => 'Kaya Toast with Soft-Boiled Eggs', 'meal_type' => 'breakfast', 'cuisine' => 'Malaysian', 'budget' => 12.00, 'servings' => 2, 'notes' => 'Served with dark soy sauce and white pepper.', 'shopping_items' => ['toast', 'kaya coconut jam', 'cold butter', 'eggs', 'dark soy sauce']],
            ['title' => 'Teh Tarik (Pulled Milk Tea) & Ipoh White Coffee', 'meal_type' => 'breakfast', 'cuisine' => 'Malaysian', 'budget' => 7.00, 'servings' => 2, 'notes' => 'Kopitiam-style drinks.', 'shopping_items' => ['tea', 'coffee', 'condensed milk', 'evaporated milk']],
            ['title' => 'Roti Canai with Dhal Curry', 'meal_type' => 'breakfast', 'cuisine' => 'Malaysian', 'budget' => 11.00, 'servings' => 2, 'notes' => 'Flaky flatbread with mild dhal curry.', 'shopping_items' => ['flour', 'dhal lentils', 'curry spices', 'ghee']],
            ['title' => 'Ekonomi Bee Hoon', 'meal_type' => 'breakfast', 'cuisine' => 'Malaysian', 'budget' => 10.00, 'servings' => 2, 'notes' => 'Simple soy-sauce rice vermicelli.', 'shopping_items' => ['rice vermicelli', 'soy sauce', 'egg', 'luncheon meat']],
            ['title' => 'Singaporean Kaya Butter Toast Set', 'meal_type' => 'breakfast', 'cuisine' => 'Singaporean', 'budget' => 13.00, 'servings' => 2, 'notes' => 'Brown or white toast with Kopi-O.', 'shopping_items' => ['toast', 'kaya', 'butter', 'soft-boiled eggs', 'Kopi-O']],
            ['title' => 'Chwee Kueh', 'meal_type' => 'breakfast', 'cuisine' => 'Singaporean', 'budget' => 8.00, 'servings' => 3, 'notes' => 'Steamed rice cakes with preserved radish.', 'shopping_items' => ['rice flour', 'preserved radish', 'chili sauce']],
            ['title' => 'Chai Tow Kway (Fried Carrot Cake)', 'meal_type' => 'breakfast', 'cuisine' => 'Singaporean', 'budget' => 12.00, 'servings' => 3, 'notes' => 'Choose white or black version.', 'shopping_items' => ['radish', 'rice flour', 'egg', 'garlic', 'sweet dark soy sauce']],
            ['title' => 'Singapore Hokkien Prawn Mee', 'meal_type' => 'breakfast', 'cuisine' => 'Singaporean', 'budget' => 18.00, 'servings' => 3, 'notes' => 'Yellow noodles and rice noodles in prawn stock.', 'shopping_items' => ['yellow noodles', 'thick rice noodles', 'prawn stock', 'lime', 'sambal']],
            ['title' => 'Jok Moo (Thai Pork Congee)', 'meal_type' => 'breakfast', 'cuisine' => 'Thai', 'budget' => 11.00, 'servings' => 3, 'notes' => 'Served with ginger and soft-boiled egg.', 'shopping_items' => ['rice', 'pork meatballs', 'ginger', 'scallion', 'soft-boiled egg']],
            ['title' => 'Moo Ping with Sticky Rice (Khao Niao)', 'meal_type' => 'breakfast', 'cuisine' => 'Thai', 'budget' => 15.00, 'servings' => 2, 'notes' => 'Grilled pork skewers with sticky rice.', 'shopping_items' => ['pork belly', 'garlic', 'coconut milk', 'sticky rice', 'banana leaf']],
            ['title' => 'Kuay Teow Nam Sai', 'meal_type' => 'breakfast', 'cuisine' => 'Thai', 'budget' => 12.00, 'servings' => 2, 'notes' => 'Clear soup rice noodles.', 'shopping_items' => ['rice noodles', 'pork bones', 'fish balls', 'pork slices', 'bean sprouts']],
            ['title' => 'Sangkhaya Bai Toey (Pandan Custard with Steamed Bread) with Thai Iced Tea / Cha Yen', 'meal_type' => 'breakfast', 'cuisine' => 'Thai', 'budget' => 10.00, 'servings' => 2, 'notes' => 'Sweet pandan custard with warm bread.', 'shopping_items' => ['pandan leaf', 'coconut milk', 'custard', 'steamed bread', 'Thai tea']],
        ];
    }

    public static function lunchAndDinner(): array
    {
        return [
            ['title' => 'Dim Sum (Cantonese Morning Tea)', 'meal_type' => 'lunch', 'cuisine' => 'Chinese', 'budget' => 25.00, 'servings' => 4, 'notes' => 'Assorted small plates.', 'shopping_items' => ['dumpling wrappers', 'shrimp', 'pork', 'bamboo shoots']],
            ['title' => 'Steamed Shrimp Dumplings (Har Gow)', 'meal_type' => 'lunch', 'cuisine' => 'Chinese', 'budget' => 18.00, 'servings' => 3, 'notes' => 'Translucent shrimp dumplings.', 'shopping_items' => ['shrimp', 'wheat starch', 'bamboo shoots', 'scallion']],
            ['title' => 'Open-Faced Pork & Shrimp Dumplings (Siu Mai)', 'meal_type' => 'lunch', 'cuisine' => 'Chinese', 'budget' => 18.00, 'servings' => 3, 'notes' => 'Pork and shrimp filling.', 'shopping_items' => ['pork', 'shrimp', 'mushroom', 'dumpling wrappers']],
            ['title' => 'BBQ Pork Buns (Char Siu Bao)', 'meal_type' => 'lunch', 'cuisine' => 'Chinese', 'budget' => 14.00, 'servings' => 4, 'notes' => 'Steamed sweet BBQ pork buns.', 'shopping_items' => ['BBQ pork', 'flour', 'sugar', 'yeast']],
            ['title' => 'Steamed Rice Noodle Rolls (Cheung Fun)', 'meal_type' => 'lunch', 'cuisine' => 'Chinese', 'budget' => 15.00, 'servings' => 3, 'notes' => 'Soft rice noodle rolls with soy sauce.', 'shopping_items' => ['rice flour', 'shrimp', 'pork', 'soy sauce']],
            ['title' => 'Soup Dumplings (Xiao Long Bao)', 'meal_type' => 'lunch', 'cuisine' => 'Chinese', 'budget' => 22.00, 'servings' => 3, 'notes' => 'Serve with black vinegar and ginger.', 'shopping_items' => ['pork', 'aspic', 'flour', 'ginger', 'black vinegar']],
            ['title' => 'Cantonese Roast Duck & BBQ Pork (Char Siu)', 'meal_type' => 'dinner', 'cuisine' => 'Chinese', 'budget' => 35.00, 'servings' => 5, 'notes' => 'BBQ shop special.', 'shopping_items' => ['duck', 'pork belly', 'hoisin sauce', 'honey', 'five-spice powder']],
            ['title' => 'Peking Duck', 'meal_type' => 'dinner', 'cuisine' => 'Chinese', 'budget' => 45.00, 'servings' => 5, 'notes' => 'Served with pancakes and cucumber.', 'shopping_items' => ['duck', 'pancakes', 'hoisin sauce', 'cucumber', 'scallion']],
            ['title' => 'Ginger and Scallion Lobster', 'meal_type' => 'dinner', 'cuisine' => 'Chinese', 'budget' => 48.00, 'servings' => 4, 'notes' => 'Local seafood style.', 'shopping_items' => ['lobster', 'ginger', 'scallion', 'soy sauce', 'cooking wine']],
            ['title' => 'Kung Pao Chicken', 'meal_type' => 'lunch', 'cuisine' => 'Chinese', 'budget' => 20.00, 'servings' => 3, 'notes' => 'Spicy chicken with peanuts.', 'shopping_items' => ['chicken', 'peanuts', 'dried chili', 'scallion', 'soy sauce']],
            ['title' => 'Mapo Tofu', 'meal_type' => 'dinner', 'cuisine' => 'Chinese', 'budget' => 16.00, 'servings' => 3, 'notes' => 'Sichuan-style tofu.', 'shopping_items' => ['tofu', 'minced beef', 'doubanjiang', 'Sichuan peppercorn', 'scallion']],
            ['title' => 'Sichuan Boiled Beef in Chili Oil', 'meal_type' => 'dinner', 'cuisine' => 'Chinese', 'budget' => 30.00, 'servings' => 4, 'notes' => 'Spicy beef and chili oil.', 'shopping_items' => ['beef', 'chili oil', 'doubanjiang', 'garlic', 'bean sprouts']],
            ['title' => 'Beef Rendang', 'meal_type' => 'dinner', 'cuisine' => 'Indonesian', 'budget' => 32.00, 'servings' => 4, 'notes' => 'Slow-cooked beef in coconut spice paste.', 'shopping_items' => ['beef', 'coconut milk', 'curry spices', 'kaffir lime leaf']],
            ['title' => 'Nasi Goreng', 'meal_type' => 'lunch', 'cuisine' => 'Indonesian', 'budget' => 18.00, 'servings' => 3, 'notes' => 'Sweet soy sauce fried rice.', 'shopping_items' => ['rice', 'egg', 'chicken', 'sweet soy sauce', 'shrimp crackers']],
            ['title' => 'Mie Goreng', 'meal_type' => 'lunch', 'cuisine' => 'Indonesian', 'budget' => 17.00, 'servings' => 3, 'notes' => 'Indonesian-style fried noodles.', 'shopping_items' => ['noodles', 'egg', 'chicken', 'sweet soy sauce', 'vegetables']],
            ['title' => 'Gado-Gado', 'meal_type' => 'lunch', 'cuisine' => 'Indonesian', 'budget' => 19.00, 'servings' => 3, 'notes' => 'Vegetables with peanut sauce.', 'shopping_items' => ['boiled vegetables', 'tofu', 'tempeh', 'egg', 'peanut sauce']],
            ['title' => 'Nasi Campur', 'meal_type' => 'dinner', 'cuisine' => 'Indonesian', 'budget' => 24.00, 'servings' => 4, 'notes' => 'Mixed rice platter.', 'shopping_items' => ['rice', 'curry chicken', 'tempeh', 'sambal', 'egg']],
            ['title' => 'Nasi Lemak', 'meal_type' => 'lunch', 'cuisine' => 'Malaysian', 'budget' => 18.00, 'servings' => 3, 'notes' => 'Coconut rice with sambal.', 'shopping_items' => ['rice', 'coconut milk', 'rendang chicken', 'anchovies', 'peanuts', 'egg', 'sambal']],
            ['title' => 'Char Kway Teow', 'meal_type' => 'lunch', 'cuisine' => 'Malaysian', 'budget' => 20.00, 'servings' => 3, 'notes' => 'Wok-fried flat rice noodles.', 'shopping_items' => ['flat rice noodles', 'prawns', 'Chinese sausage', 'bean sprouts', 'chives']],
            ['title' => 'Roti Canai with Curry', 'meal_type' => 'lunch', 'cuisine' => 'Malaysian', 'budget' => 15.00, 'servings' => 2, 'notes' => 'Flatbread with chicken or potato curry.', 'shopping_items' => ['flatbread', 'chicken curry', 'potato curry', 'ghee']],
            ['title' => 'Penang Prawn Noodle Soup (Hokkien Mee)', 'meal_type' => 'lunch', 'cuisine' => 'Malaysian', 'budget' => 22.00, 'servings' => 3, 'notes' => 'Rich prawn and pork broth.', 'shopping_items' => ['prawn shells', 'pork bones', 'yellow noodles', 'rice noodles', 'chili']],
            ['title' => 'Chicken or Beef Satay', 'meal_type' => 'dinner', 'cuisine' => 'Malaysian', 'budget' => 26.00, 'servings' => 4, 'notes' => 'Skewers with peanut sauce.', 'shopping_items' => ['chicken', 'beef', 'turmeric', 'peanut sauce', 'skewers']],
            ['title' => 'Hainanese Chicken Rice', 'meal_type' => 'lunch', 'cuisine' => 'Singaporean', 'budget' => 21.00, 'servings' => 3, 'notes' => 'Poached chicken with fragrant rice.', 'shopping_items' => ['chicken', 'rice', 'ginger', 'scallion', 'dark soy sauce', 'chili sauce']],
            ['title' => 'Singapore Laksa', 'meal_type' => 'dinner', 'cuisine' => 'Singaporean', 'budget' => 25.00, 'servings' => 3, 'notes' => 'Coconut shrimp broth.', 'shopping_items' => ['thick rice noodles', 'shrimp', 'fish cake', 'tofu puffs', 'coconut milk', 'shrimp paste']],
            ['title' => 'Chili Crab', 'meal_type' => 'dinner', 'cuisine' => 'Singaporean', 'budget' => 55.00, 'servings' => 4, 'notes' => 'Use Dungeness crab in Canada.', 'shopping_items' => ['crab', 'tomato', 'egg', 'chili sauce', 'fried mantou buns']],
            ['title' => 'Bak Kut Teh', 'meal_type' => 'dinner', 'cuisine' => 'Singaporean', 'budget' => 24.00, 'servings' => 4, 'notes' => 'Pepper or herbal pork rib soup.', 'shopping_items' => ['pork ribs', 'pepper', 'herbal broth mix', 'rice', 'You Tiao']],
            ['title' => 'Black Pepper Beef', 'meal_type' => 'dinner', 'cuisine' => 'Singaporean', 'budget' => 28.00, 'servings' => 3, 'notes' => 'Quick stir-fry with black pepper sauce.', 'shopping_items' => ['beef', 'black pepper sauce', 'onion', 'bell pepper']],
            ['title' => 'Pad Thai', 'meal_type' => 'lunch', 'cuisine' => 'Thai', 'budget' => 22.00, 'servings' => 3, 'notes' => 'Sweet and sour rice noodles.', 'shopping_items' => ['rice noodles', 'shrimp', 'tofu', 'peanuts', 'bean sprouts', 'tamarind sauce']],
            ['title' => 'Green Curry Chicken (Gaeng Keow Wan)', 'meal_type' => 'dinner', 'cuisine' => 'Thai', 'budget' => 27.00, 'servings' => 4, 'notes' => 'Served with jasmine rice.', 'shopping_items' => ['green curry paste', 'coconut milk', 'chicken', 'Thai basil', 'jasmine rice']],
            ['title' => 'Tom Yum Goong (Spicy & Sour Prawn Soup)', 'meal_type' => 'dinner', 'cuisine' => 'Thai', 'budget' => 26.00, 'servings' => 3, 'notes' => 'Hot and sour prawn soup.', 'shopping_items' => ['prawns', 'lemongrass', 'galangal', 'lime', 'chili']],
            ['title' => 'Pad Kra Pao (Thai Basil Stir-Fry)', 'meal_type' => 'lunch', 'cuisine' => 'Thai', 'budget' => 18.00, 'servings' => 2, 'notes' => 'Served with a fried egg.', 'shopping_items' => ['minced pork', 'holy basil', 'garlic', 'chili', 'fried egg']],
            ['title' => 'Pineapple Fried Rice', 'meal_type' => 'dinner', 'cuisine' => 'Thai', 'budget' => 23.00, 'servings' => 3, 'notes' => 'Curry fried rice with pineapple.', 'shopping_items' => ['curry powder', 'shrimp', 'cashews', 'raisins', 'fresh pineapple']],
            ['title' => 'Massaman Beef Curry', 'meal_type' => 'dinner', 'cuisine' => 'Thai', 'budget' => 30.00, 'servings' => 4, 'notes' => 'Mild curry with potato and peanuts.', 'shopping_items' => ['beef', 'Massaman curry paste', 'coconut milk', 'potato', 'peanuts']],
        ];
    }
}
