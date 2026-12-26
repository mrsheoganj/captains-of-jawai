<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Wording for a website that shows no prices (Settings → Enquiry Form → price left empty). The saved texts keep
 * their {price} and {price_each} placeholders, so entering a price again brings the original sentences back.
 */
final class PriceText
{
    private const RULES = [
        // Search titles and descriptions
        '~, Timings, from \{price\}~u' => ' and Timings',
        '~ and price from \{price\} per jeep~u' => ' and how to book',
        '~, price from \{price\}(?: per jeep)?,~u' => ',',
        '~priced per jeep from \{price\}, so a full jeep of six works out at about \{price_each\} each~u' => 'priced per jeep, so a full jeep of six costs the least per person',
        '~\bPrices from \{price\} per jeep~u' => 'Priced per jeep',
        '~\bSafaris from \{price\} per jeep~u' => 'Safaris are priced per jeep',
        '~, safaris from \{price\} per jeep~u' => ', safaris are priced per jeep',
        '~leopard safaris from \{price\} per jeep \(~u' => 'leopard safaris are priced per jeep (',
        // A jeep and its cost per person
        '~\bstarts from \{price\}(?: per jeep)?(?:, about \{price_each\} each for a full jeep(?: of six)?|; for a full jeep that is about \{price_each\} per person)~u' => 'is priced per jeep, not per person',
        '~\band starts from \{price\}(?: per jeep)?~u' => 'and is priced per jeep',
        '~\bstarts from \{price\}, whoever is in it~u' => 'has one price, whoever is in it',
        '~: with six guests, a \{price\} jeep works out at about \{price_each\} each~u' => ' per person',
        '~From \{price\} per jeep, up to six guests; a \{price\} jeep works out at about \{price_each\} each when full~u' => 'Per jeep, up to six guests',
        '~From \{price\} per jeep; a full jeep works out at about \{price_each\} per person\.~u' => 'The price is per jeep, so a full jeep costs the least per person.',
        '~(</strong>) about \{price_each\} each~u' => '$1 a sixth of the price each',
        '~<td>about \{price_each\}</td>~u' => '<td>one sixth of the jeep price</td>',
        '~splits the cost; \{price_each\} each at the listed price~u' => 'splits the cost six ways',
        // Sentences
        '~The jeep price starts (?:<strong>)?from \{price\}(?:</strong>)?\.~u' => 'We confirm the jeep price for your date when you enquire.',
        '~Pricing starts (?:<strong>)?from \{price\} per jeep(?:</strong>)?~u' => 'Safaris are priced <strong>per jeep</strong>',
        '~\bstart <strong>from \{price\} per jeep</strong>~u' => 'are priced <strong>per jeep</strong>',
        '~\bstart from \{price\} per jeep~u' => 'are priced per jeep',
        '~\bStarts from \{price\} per jeep~u' => 'Priced per jeep',
        '~\| From \{price\} per jeep,? for up to six guests\.~u' => '| The price is per jeep, for up to six guests. Send us your date and we will confirm it.',
        '~(\?[^\n|]*)\| From \{price\} per jeep\.~u' => '$1| The price is per jeep. Send us your date and we will confirm it.',
        '~<td>from \{price\} per jeep</td>~u' => '<td>on request</td>',
        '~\bFrom \{price\} per jeep for~u' => 'Priced per jeep for',
        '~\bFrom \{price\} per jeep~u' => 'Per jeep',
        '~(Price:(?:</strong>)?) from \{price\} per jeep~u' => '$1 per jeep',
        '~ \(from \{price\} per jeep\)~u' => '',
        '~, from \{price\} per jeep for up to six guests~u' => ', in a private jeep for up to six guests',
        // Hindi
        '~कीमत \{price\} प्रति जीप से शुरू होती है~u' => 'कीमत प्रति जीप होती है, प्रति व्यक्ति नहीं',
        '~प्रति जीप \{price\} से शुरू होती है~u' => 'प्रति जीप होती है, प्रति व्यक्ति नहीं',
        '~प्रति जीप \{price\} से शुरू, ~u' => '',
        '~, कीमत \{price\} से~u' => ' और कीमत',
        // Everything else: drop the phrase
        '~,?\s*(?:<strong>)?\bfrom \{price\}(?: per jeep)?(?:</strong>)?~u' => '',
        '~\s*(?:\babout )?\{price(?:_each)?\}~u' => '',
    ];

    public static function without(string $text): string
    {
        return (string) preg_replace(array_keys(self::RULES), array_values(self::RULES), $text);
    }
}
