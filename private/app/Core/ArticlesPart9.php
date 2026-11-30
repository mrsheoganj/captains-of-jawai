<?php
declare(strict_types=1);

namespace App\Core;

/** Articles 124–138: the reserve, "near me" and "best leopard safari" searches, and Hindi guides. Part of {@see Articles}. */
final class ArticlesPart9
{
    public static function rows(): array
    {
        return [
            [
                'slug' => 'jawai-bandh-leopard-conservation-reserve', 'title' => 'Jawai Bandh Leopard Conservation Reserve explained', 'img' => 'leopard-basking',
                'intro' => 'What the Jawai Bandh Leopard Conservation Reserve is, how big it is and how it differs from a national park.',
                'mt' => 'Jawai Bandh Leopard Conservation Reserve: Size, Rules & Facts',
                'md' => 'The Jawai Bandh Leopard Conservation Reserve covers about 19.8 sq km in Pali, Rajasthan. Facts, rules and how it differs from a national park.',
                'body' => <<<'HTML'
<p>The <strong>Jawai Bandh Leopard Conservation Reserve</strong> protects the granite hills, scrub and water around the Jawai Dam in Pali district, Rajasthan.</p>
<h2>Key facts</h2>
<ul>
<li><strong>Size:</strong> roughly 19.8 square kilometres.</li>
<li><strong>Animals:</strong> an estimated 50 to 70 leopards (no official count), plus sloth bears, wolves, chinkara, crocodiles and birds.</li>
<li><strong>Water:</strong> the Jawai Dam, built between 1946 and 1957.</li>
<li><strong>People:</strong> local Rabari communities live and graze animals around it.</li>
</ul>
<h2>Reserve, park or sanctuary?</h2>
<p>It is a <em>conservation reserve</em>, a category that allows people and wildlife to share land. That is why leopards here live near villages. See <a href="/conservation-reserve-vs-national-park-vs-sanctuary/">reserve vs national park vs sanctuary</a>.</p>
<p>Read more: <a href="/is-jawai-a-national-park/">is Jawai a national park?</a>, <a href="/jawai-leopard-reserve-rules/">reserve rules</a> and <a href="/jawai-leopard-facts/">leopard facts</a>.</p>
HTML,
                'faq' => [
                    'How big is the reserve? | Roughly 19.8 square kilometres.',
                    'Is it a national park? | No, it is a conservation reserve.',
                    'How many leopards live there? | An estimated 50 to 70; there is no official count.',
                ],
            ],
            [
                'slug' => 'jawai-safari-booking-on-whatsapp', 'title' => 'Book a Jawai safari on WhatsApp', 'img' => 'safari1',
                'intro' => 'The quickest way to check dates and book a Jawai leopard safari: send us a WhatsApp message with five details.',
                'mt' => 'Book Jawai Safari on WhatsApp: What to Send & Reply Time',
                'md' => 'Book a Jawai leopard safari on WhatsApp: send your date, morning or evening, number of guests, pick-up point and name. Safaris from {price} per jeep.',
                'body' => <<<'HTML'
<p>Many guests prefer a quick chat to a form. WhatsApp is the fastest way to check availability.</p>
<h2>What to send</h2>
<ol>
<li>Your <strong>date</strong> (and a backup date).</li>
<li><strong>Morning</strong> (6:00 to 9:00 AM) or <strong>evening</strong> (4:00 to 7:00 PM).</li>
<li>Number of <strong>guests</strong> (a jeep seats up to six).</li>
<li>Where you are staying or arriving from.</li>
<li>Any special request, such as photography or birdwatching.</li>
</ol>
<h2>What happens next</h2>
<p>We reply with availability, the price (from {price} per jeep) and where to meet. There is no online payment on the site.</p>
<p>Prefer a form? Use the <a href="/book-a-safari/">booking page</a>. Read <a href="/jawai-safari-booking-online/">booking online</a> and <a href="/how-to-book-jawai-safari/">how to book</a>.</p>
HTML,
                'faq' => [
                    'Can I book on WhatsApp? | Yes. Use the WhatsApp button on the booking page.',
                    'What should I include? | Date, morning or evening, guests, stay or arrival point and requests.',
                    'Is payment taken online? | No. We confirm details by message.',
                ],
            ],
            [
                'slug' => 'jawai-safari-booking-hindi', 'title' => 'जवाई सफारी बुकिंग कैसे करें', 'img' => 'safari-jeep',
                'intro' => 'जवाई तेंदुआ सफारी बुक करने का आसान तरीका: तारीख, सुबह या शाम, मेहमानों की संख्या और संपर्क।',
                'mt' => 'जवाई सफारी बुकिंग कैसे करें: समय, कीमत {price} से | Jawai',
                'md' => 'जवाई लेपर्ड सफारी बुकिंग: सुबह 6 से 9 और शाम 4 से 7 बजे। प्रति जीप {price} से शुरू, एक जीप में 6 मेहमान। बुकिंग का तरीका।',
                'body' => <<<'HTML'
<p>जवाई राजस्थान के पाली जिले में है और अपने तेंदुओं के लिए प्रसिद्ध है। बुकिंग बहुत आसान है।</p>
<h2>बुकिंग के कदम</h2>
<ol>
<li>अपनी <strong>तारीख</strong> चुनें।</li>
<li><strong>सुबह की सफारी</strong> (6:00 से 9:00 बजे) या <strong>शाम की सफारी</strong> (4:00 से 7:00 बजे) चुनें।</li>
<li><a href="/book-a-safari/">बुकिंग फॉर्म</a> भरें या WhatsApp पर संदेश भेजें।</li>
<li>हम उपलब्धता और कीमत की पुष्टि करेंगे।</li>
</ol>
<h2>कीमत</h2>
<p>सफारी की कीमत प्रति जीप {price} से शुरू होती है। एक जीप में अधिकतम 6 मेहमान बैठ सकते हैं।</p>
<p>तेंदुआ दिखने की गारंटी नहीं दी जा सकती, क्योंकि ये जंगली जानवर हैं। अंग्रेजी में विस्तृत जानकारी: <a href="/jawai-safari-booking-online/">Jawai safari booking online</a>।</p>
HTML,
                'faq' => [
                    'जवाई सफारी का समय क्या है? | सुबह 6:00 से 9:00 बजे और शाम 4:00 से 7:00 बजे।',
                    'एक जीप में कितने लोग बैठ सकते हैं? | अधिकतम 6 मेहमान।',
                    'क्या ऑनलाइन भुगतान होता है? | नहीं, हम संदेश से बुकिंग की पुष्टि करते हैं।',
                ],
            ],
            [
                'slug' => 'jawai-ghumne-ka-sahi-samay', 'title' => 'जवाई घूमने का सही समय', 'img' => 'sunset-valley',
                'intro' => 'जवाई घूमने के लिए सबसे अच्छा मौसम अक्टूबर से मार्च है। हर मौसम की जानकारी हिंदी में।',
                'mt' => 'जवाई घूमने का सही समय: कौन सा महीना सबसे अच्छा | Jawai',
                'md' => 'जवाई घूमने का सही समय अक्टूबर से मार्च है। सर्दी, गर्मी और बारिश में जवाई कैसा रहता है और तेंदुआ सफारी के लिए कौन सा महीना बेहतर है।',
                'body' => <<<'HTML'
<h2>मौसम के अनुसार जवाई</h2>
<table>
<thead><tr><th>मौसम</th><th>महीने</th><th>कैसा रहता है</th></tr></thead>
<tbody>
<tr><td>सर्दी</td><td>नवंबर से फरवरी</td><td>सुबह ठंड, दिन सुहावना; घूमने का सबसे अच्छा समय</td></tr>
<tr><td>अक्टूबर और मार्च</td><td>सीजन की शुरुआत और अंत</td><td>मौसम अच्छा, भीड़ कम</td></tr>
<tr><td>गर्मी</td><td>अप्रैल से जून</td><td>बहुत गर्म; सुबह या शाम की सफारी चुनें</td></tr>
<tr><td>बारिश</td><td>जुलाई से सितंबर</td><td>हरियाली और भरा हुआ बांध, पर जानवर कम दिखते हैं</td></tr>
</tbody>
</table>
<h2>सफारी का समय</h2>
<p>सुबह 6:00 से 9:00 बजे और शाम 4:00 से 7:00 बजे।</p>
<p>अंग्रेजी में विस्तार से: <a href="/best-month-for-jawai-leopard-safari/">best month for Jawai</a> और <a href="/jawai-weather-by-month/">weather by month</a>। <a href="/book-a-safari/">सफारी बुक करें</a>।</p>
HTML,
                'faq' => [
                    'जवाई घूमने का सबसे अच्छा समय कौन सा है? | अक्टूबर से मार्च, खासकर नवंबर से फरवरी।',
                    'क्या गर्मी में जा सकते हैं? | जा सकते हैं, पर दोपहर बहुत गर्म होती है; सुबह या शाम की सफारी चुनें।',
                    'क्या बारिश में सफारी होती है? | मौसम के हिसाब से बदल सकती है; यात्रा से पहले पूछ लें।',
                ],
            ],
            [
                'slug' => 'jawai-me-ghumne-ki-jagah', 'title' => 'जवाई में घूमने की जगह', 'img' => 'granite-dome-dusk',
                'intro' => 'जवाई में घूमने की जगहें: तेंदुआ सफारी, जवाई बांध, पहाड़ी मंदिर, रबारी गांव और आसपास के पर्यटन स्थल।',
                'mt' => 'जवाई में घूमने की जगह: सफारी, बांध, मंदिर और गांव | Jawai',
                'md' => 'जवाई में घूमने की जगह: तेंदुआ सफारी, जवाई बांध, देवगिरि और अन्य मंदिर, रबारी गांव। रणकपुर 48 किमी और कुंभलगढ़ 81 किमी दूर।',
                'body' => <<<'HTML'
<h2>जवाई में क्या देखें</h2>
<ul>
<li><strong>तेंदुआ सफारी:</strong> सुबह 6:00 से 9:00 और शाम 4:00 से 7:00 बजे।</li>
<li><strong>जवाई बांध:</strong> पक्षी, मगरमच्छ और सुंदर सूर्यास्त।</li>
<li><strong>मंदिर:</strong> देवगिरि (आशापुरा माता गुफा मंदिर), कंबेश्वर महादेव और अन्य।</li>
<li><strong>रबारी गांव:</strong> पारंपरिक पहनावा और जीवन।</li>
</ul>
<h2>आसपास</h2>
<ul>
<li>रणकपुर जैन मंदिर: बेरा से लगभग 48 किमी।</li>
<li>कुंभलगढ़ किला: लगभग 81 किमी।</li>
<li>माउंट आबू: लगभग 99 किमी।</li>
</ul>
<p>अंग्रेजी में: <a href="/things-to-do-in-jawai/">things to do in Jawai</a> और <a href="/temples-near-jawai/">temples near Jawai</a>। <a href="/book-a-safari/">सफारी बुक करें</a>।</p>
HTML,
                'faq' => [
                    'जवाई में सबसे खास क्या है? | तेंदुआ सफारी और ग्रेनाइट की पहाड़ियाँ।',
                    'रणकपुर कितना दूर है? | बेरा से लगभग 48 किमी।',
                    'कितने दिन काफी हैं? | दो से तीन दिन।',
                ],
            ],
            [
                'slug' => 'leopard-safari-near-me', 'title' => 'Leopard safari near me: Jawai, Rajasthan', 'img' => 'leopard1',
                'intro' => 'Searching for a leopard safari near you? Jawai is within a day\'s travel of Udaipur, Jodhpur and Ahmedabad.',
                'mt' => 'Leopard Safari Near Me: Jawai, Rajasthan Distances & Booking',
                'md' => 'Leopard safari near me: Jawai is about 115 km from Udaipur, 170 km from Jodhpur and 283 km from Ahmedabad. Distances, timings and how to book.',
                'body' => <<<'HTML'
<p>If you are in western India, you may be closer to a leopard safari than you think. Jawai, in Pali district, Rajasthan, is known for leopards that rest on granite hills close to villages.</p>
<h2>How far is Jawai?</h2>
<table>
<thead><tr><th>From</th><th>Road distance</th></tr></thead>
<tbody>
<tr><td>Udaipur</td><td>about 115 km</td></tr>
<tr><td>Jodhpur</td><td>about 170 km</td></tr>
<tr><td>Ahmedabad</td><td>about 283 km</td></tr>
<tr><td>Jaipur</td><td>about 387 km</td></tr>
</tbody>
</table>
<h2>Plan it</h2>
<p>Safaris run 6:00 to 9:00 AM and 4:00 to 7:00 PM, from {price} per jeep. See <a href="/jawai-distance-from-major-cities/">all distances</a> and <a href="/best-gateway-city-for-jawai/">the best gateway city</a>, then <a href="/book-a-safari/">book a safari</a>.</p>
HTML,
                'faq' => [
                    'Where can I see leopards in Rajasthan? | Jawai is one of the best known places, with leopards on open granite hills.',
                    'How far is Jawai from Udaipur? | About 115 km.',
                    'Are sightings guaranteed? | No. They are wild animals.',
                ],
            ],
            [
                'slug' => 'best-leopard-safari-in-rajasthan', 'title' => 'Best leopard safari in Rajasthan', 'img' => 'leopard-portrait',
                'intro' => 'Why Jawai is one of Rajasthan\'s best leopard safaris, and what to look for when comparing places.',
                'mt' => 'Best Leopard Safari in Rajasthan: Why Jawai Stands Out',
                'md' => 'Best leopard safari in Rajasthan: Jawai offers leopards on open granite hills, private jeeps and quiet tracks. What to compare and how to choose.',
                'body' => <<<'HTML'
<p>Rajasthan has several wildlife areas. For leopards, <strong>Jawai</strong> is the one many photographers and wildlife lovers choose.</p>
<h2>Why Jawai stands out</h2>
<ul>
<li>Leopards rest on open granite hills, so they are easier to see.</li>
<li>Small private jeeps, not crowds.</li>
<li>A scenic setting: granite domes, a lake and villages.</li>
<li>Comfortable weather from October to March.</li>
</ul>
<h2>What to compare</h2>
<ul>
<li>How many vehicles share a sighting.</li>
<li>Local trackers who know the hills.</li>
<li>Honest claims: avoid any promise of guaranteed sightings.</li>
</ul>
<p>Compare with a tiger reserve: <a href="/jawai-vs-ranthambore/">Jawai vs Ranthambore</a>. Read <a href="/how-to-choose-a-jawai-safari/">how to choose a safari operator</a> and <a href="/jawai-leopard-safari/">the complete guide</a>.</p>
HTML,
                'faq' => [
                    'Where is the best place to see leopards in Rajasthan? | Jawai is one of the most popular, with leopards on open granite hills.',
                    'Is Jawai better than Ranthambore? | They are different: Jawai for leopards, Ranthambore for tigers.',
                    'When is the best time? | October to March.',
                ],
            ],
            [
                'slug' => 'best-leopard-safari-in-india', 'title' => 'Best leopard safari in India', 'img' => 'ridge-sighting',
                'intro' => 'Where to see leopards in India, and why Jawai is a favourite for relaxed, close views of leopards on rocks.',
                'mt' => 'Best Leopard Safari in India: Where to See Leopards',
                'md' => 'Best leopard safari in India: leopards live across the country, but Jawai in Rajasthan is a favourite for open rocks and private jeeps.',
                'body' => <<<'HTML'
<p>Leopards live in many parts of India, but the places where you can see them reliably are fewer.</p>
<h2>What makes a good leopard safari</h2>
<ul>
<li>Open terrain, so animals are visible.</li>
<li>Few vehicles at a sighting.</li>
<li>Knowledgeable local trackers.</li>
<li>Ethical rules: no chasing, no flash.</li>
</ul>
<h2>Why Jawai</h2>
<p>Jawai's granite hills give leopards caves and ledges in the open, and the area has an estimated 50 to 70 of them (no official count). Safaris are small and private, from {price} per jeep.</p>
<p>No place can guarantee a sighting. Read <a href="/best-leopard-safari-in-rajasthan/">best leopard safari in Rajasthan</a>, <a href="/jawai-leopard-sighting-chances/">sighting chances</a> and <a href="/jawai-leopard-facts/">leopard facts</a>.</p>
HTML,
                'faq' => [
                    'Which leopard safari is best in India? | It depends on your trip; Jawai is a favourite for open, relaxed sightings.',
                    'Are sightings guaranteed? | No, not anywhere.',
                    'Is Jawai suitable for first-timers? | Yes.',
                ],
            ],
            [
                'slug' => 'rajasthan-wildlife-safari-guide', 'title' => 'Rajasthan wildlife safari guide', 'img' => 'landscape1',
                'intro' => 'A short guide to wildlife in Rajasthan and where Jawai fits alongside the tiger reserves and bird sanctuaries.',
                'mt' => 'Rajasthan Wildlife Safari Guide: Leopards, Tigers & Birds',
                'md' => 'Rajasthan wildlife safari guide: leopards at Jawai, tigers at Ranthambore and birds at wetlands. How to combine them in one trip.',
                'body' => <<<'HTML'
<p>Rajasthan offers more than forts and palaces. Its wildlife areas suit different interests.</p>
<h2>What to see where</h2>
<table>
<thead><tr><th>Interest</th><th>Where</th></tr></thead>
<tbody>
<tr><td>Leopards on granite hills</td><td><a href="/jawai-leopard-safari/">Jawai</a></td></tr>
<tr><td>Tigers</td><td>Tiger reserves such as <a href="/jawai-vs-ranthambore/">Ranthambore</a></td></tr>
<tr><td>Water birds</td><td>Wetlands and the <a href="/birds-of-jawai/">Jawai Dam</a> in winter</td></tr>
</tbody>
</table>
<h2>Combining them</h2>
<p>Jawai fits between Udaipur and Jodhpur; see <a href="/jawai-road-trip-rajasthan/">a Rajasthan road trip with Jawai</a>. October to March is the best season.</p>
<p>Also read <a href="/best-leopard-safari-in-rajasthan/">best leopard safari in Rajasthan</a>.</p>
HTML,
                'faq' => [
                    'Which animals can I see in Rajasthan? | Leopards, tigers, deer, sloth bears, crocodiles and many birds, depending on where you go.',
                    'Where are the leopards? | Jawai is known for them.',
                    'What is the best season? | October to March.',
                ],
            ],
            [
                'slug' => 'how-to-reach-jawai-from-other-cities', 'title' => 'How to reach Jawai from Bangalore, Hyderabad, Pune and other cities', 'img' => 'granite-boulders',
                'intro' => 'From the south and east of India, fly to Delhi, Mumbai or Ahmedabad, connect to Udaipur and drive to Jawai.',
                'mt' => 'Reach Jawai from Bangalore, Hyderabad, Pune, Kolkata & More',
                'md' => 'How to reach Jawai from Bangalore, Hyderabad, Pune, Kolkata or Chennai: fly via Delhi, Mumbai or Ahmedabad to Udaipur, then drive about 2.5 hours.',
                'body' => <<<'HTML'
<p>Jawai has no airport of its own, so travellers from distant cities connect through a larger hub.</p>
<h2>The usual route</h2>
<ol>
<li>Fly from your city to <strong>Delhi, Mumbai or Ahmedabad</strong>, or direct to Udaipur if a flight is available.</li>
<li>Connect to <strong>Udaipur</strong> (about 130 km from Bera) or Jodhpur (about 175 km).</li>
<li>Take a car for the final 2.5 to 3.5 hours.</li>
</ol>
<p>Check airline schedules, since routes and timings change.</p>
<h2>Plan the safari</h2>
<p>If you land in Udaipur before midday you can make the 4:00 PM evening safari. Otherwise arrive, rest and take the 6:00 AM safari the next morning.</p>
<p>Read <a href="/flights-to-jawai/">flights to Jawai</a>, <a href="/udaipur-airport-to-jawai/">Udaipur airport to Jawai</a> and <a href="/jawai-for-international-travellers/">Jawai for international travellers</a>.</p>
HTML,
                'faq' => [
                    'Is there a direct flight to Jawai? | No, Jawai has no airport.',
                    'Which airport is closest? | Udaipur, about 130 km from Bera.',
                    'How long is the last drive? | About 2.5 to 3 hours from Udaipur.',
                ],
            ],
            [
                'slug' => 'why-private-gypsy-safari-jawai', 'title' => 'Why choose a private gypsy safari in Jawai', 'img' => 'safari-jeep',
                'intro' => 'The case for a private open 4x4 gypsy: quiet, flexible and better for photography and families.',
                'mt' => 'Private Gypsy Safari in Jawai: 6 Reasons to Choose One',
                'md' => 'Why choose a private gypsy safari in Jawai: quieter, flexible timing, better for photos and families. Open 4x4 for your group from {price}.',
                'body' => <<<'HTML'
<ol>
<li><strong>Quiet.</strong> Only your group, so you can listen for alarm calls.</li>
<li><strong>Flexible.</strong> Stay longer at a sighting, or move on.</li>
<li><strong>Good for photographers.</strong> Choose your position for the light.</li>
<li><strong>Family friendly.</strong> Set the pace for children and elders.</li>
<li><strong>Local tracker.</strong> Knowledge of each hill.</li>
<li><strong>Fair price.</strong> From {price} per jeep for up to six guests.</li>
</ol>
<p>Prefer to share? See <a href="/private-vs-shared-jawai-safari/">private or shared</a>. Read <a href="/jawai-safari-package-whats-included/">what is included</a> and <a href="/book-a-safari/">book a safari</a>.</p>
HTML,
                'faq' => [
                    'What is a gypsy? | An open 4x4 jeep used for safaris.',
                    'How many guests fit? | Up to six.',
                    'Is a private jeep worth it? | Yes, for photography and families.',
                ],
            ],
            [
                'slug' => 'jawai-safari-duration', 'title' => 'How long is a Jawai safari?', 'img' => 'lake-reflection',
                'intro' => 'A Jawai leopard safari runs about three hours. How the morning and evening windows work.',
                'mt' => 'How Long Is a Jawai Safari? 3 Hours, Morning or Evening',
                'md' => 'A Jawai leopard safari lasts about three hours: morning 6:00 to 9:00 AM or evening 4:00 to 7:00 PM. What happens in each hour.',
                'body' => <<<'HTML'
<p>Each safari is about <strong>three hours</strong>.</p>
<h2>The two windows</h2>
<ul>
<li><strong>Morning:</strong> 6:00 to 9:00 AM.</li>
<li><strong>Evening:</strong> 4:00 to 7:00 PM.</li>
</ul>
<h2>How the time is used</h2>
<ul>
<li>The first part: driving to the hills and looking for fresh signs.</li>
<li>The middle: watching sightings, birds and landscapes.</li>
<li>The last part: light changes, sunrise or sunset stops.</li>
</ul>
<p>Longer photography drives are available on request. Read <a href="/jawai-safari-timings/">Jawai safari timings</a> and <a href="/jawai-morning-safari/">morning safari</a>.</p>
HTML,
                'faq' => [
                    'How long is the safari? | About three hours.',
                    'Can it be longer? | Longer photography drives can be arranged.',
                    'Are there breaks? | Short stops for photographs and viewing.',
                ],
            ],
            [
                'slug' => 'jawai-safari-meeting-point-and-pickup', 'title' => 'Jawai safari meeting point and pick-up', 'img' => 'safari-guests',
                'intro' => 'Where and when to meet for your Jawai safari, and how to arrange a pick-up from your stay.',
                'mt' => 'Jawai Safari Meeting Point & Pick-Up: How It Works',
                'md' => 'Jawai safari meeting point and pick-up: we confirm the place and time when you book, usually 15 minutes before the 6:00 AM or 4:00 PM start.',
                'body' => <<<'HTML'
<p>When you book, we confirm the meeting place and time by message.</p>
<h2>What to expect</h2>
<ul>
<li>Be ready about <strong>15 minutes</strong> before the 6:00 AM or 4:00 PM start.</li>
<li>Tell us where you are staying so we can plan pick-up.</li>
<li>Share your phone number for the driver.</li>
</ul>
<h2>Tips</h2>
<ul>
<li>Have water, layers and your camera ready.</li>
<li>If you are running late, message us.</li>
</ul>
<p>Read <a href="/jawai-safari-booking-online/">booking online</a> and <a href="/jawai-trip-checklist/">the trip checklist</a>.</p>
HTML,
                'faq' => [
                    'Where do we meet? | We confirm it when you book.',
                    'Is pick-up possible? | Tell us where you stay and we will plan it.',
                    'How early should I be ready? | About 15 minutes before the start.',
                ],
            ],
            [
                'slug' => 'jawai-rainy-day-plan', 'title' => 'Rainy day plan in Jawai', 'img' => 'bandh-shoreline',
                'intro' => 'What to do if rain affects your safari: village visits, temples, photography indoors and flexible dates.',
                'mt' => 'Rainy Day Plan in Jawai: Monsoon Safari Backup Ideas',
                'md' => 'Rainy day plan in Jawai: when showers affect the safari, visit a village, a temple, enjoy local food or move your safari. Monsoon backup ideas.',
                'body' => <<<'HTML'
<p>Rain is most likely from July to September. Safaris may be adjusted for weather.</p>
<h2>Ideas</h2>
<ul>
<li>Move your safari to another slot or day; ask us.</li>
<li>Visit a <a href="/jawai-village-life-visit/">village</a> in a light shower.</li>
<li>Stop at a <a href="/temples-near-jawai/">temple</a>.</li>
<li>Enjoy a slow meal; see <a href="/what-to-eat-near-jawai/">what to eat near Jawai</a>.</li>
<li>Edit photographs and plan tomorrow.</li>
</ul>
<h2>Pack</h2>
<p>A rain jacket, a dry bag for cameras and insect repellent.</p>
<p>Read <a href="/jawai-in-monsoon/">Jawai in the monsoon</a> and <a href="/jawai-in-september/">Jawai in September</a>.</p>
HTML,
                'faq' => [
                    'Is the safari cancelled in rain? | It may be adjusted. Ask us before you travel.',
                    'Can I reschedule? | Ask us; options depend on availability.',
                    'What should I bring? | A rain jacket and a cover for cameras.',
                ],
            ],
        ];
    }
}
