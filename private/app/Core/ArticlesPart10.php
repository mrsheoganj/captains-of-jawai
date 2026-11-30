<?php
declare(strict_types=1);

namespace App\Core;

/** Articles 139–153: wildlife knowledge, reserves explained, weekend trips and nearby towns. Part of {@see Articles}. */
final class ArticlesPart10
{
    public static function rows(): array
    {
        return [
            [
                'slug' => 'ethical-wildlife-tourism-jawai', 'title' => 'Ethical wildlife tourism in Jawai', 'img' => 'leopard2',
                'intro' => 'What ethical leopard tourism looks like: distance, silence, small groups and benefits for local people.',
                'mt' => 'Ethical Wildlife Tourism in Jawai: How to Watch Leopards Well',
                'md' => 'Ethical wildlife tourism in Jawai: keep distance, stay quiet, use small groups and support local people. How to watch leopards responsibly.',
                'body' => <<<'HTML'
<p>Good wildlife tourism leaves animals undisturbed and benefits the people who live with them.</p>
<h2>What it looks like</h2>
<ul>
<li><strong>Distance:</strong> the vehicle never blocks or chases an animal.</li>
<li><strong>Silence:</strong> low voices, no music, no flash, no drones.</li>
<li><strong>Small groups:</strong> few vehicles at a sighting.</li>
<li><strong>Local benefit:</strong> local guides, trackers and artisans are paid fairly.</li>
<li><strong>Honest marketing:</strong> no guaranteed sightings.</li>
</ul>
<h2>What you can do</h2>
<p>Follow your guide, keep to the track and leave no litter. Read <a href="/jawai-safari-etiquette/">safari etiquette</a>, <a href="/jawai-conservation-and-community/">conservation and community</a> and <a href="/jawai-leopard-reserve-rules/">reserve rules</a>.</p>
HTML,
                'faq' => [
                    'What makes a safari ethical? | Distance, quiet, small groups and local benefit.',
                    'Are drones allowed? | No.',
                    'Do you promise sightings? | No.',
                ],
            ],
            [
                'slug' => 'how-to-identify-leopards-by-spots', 'title' => 'How to identify leopards by their spots', 'img' => 'leopard-portrait',
                'intro' => 'Each leopard\'s rosette pattern is unique. How trackers and photographers tell individuals apart.',
                'mt' => 'How to Identify Leopards by Their Spots: Rosettes & Whiskers',
                'md' => 'How to identify leopards by their spots: each animal has a unique rosette pattern, plus whisker spots and face marks. Tips for photographers in Jawai.',
                'body' => <<<'HTML'
<p>Like fingerprints, a leopard's spot pattern is unique. Researchers and local trackers use it to recognise individuals.</p>
<h2>What to look at</h2>
<ul>
<li><strong>Rosettes</strong> on the flanks and shoulders.</li>
<li><strong>Whisker spots,</strong> the rows of dots on each side of the muzzle.</li>
<li><strong>Face and ear marks,</strong> including scars and notches.</li>
<li><strong>Tail ring pattern.</strong></li>
</ul>
<h2>Photographer's tip</h2>
<p>Get a clear side-on shot of the flank and a close-up of the face. Note the date and place. Local trackers often know individual animals by name.</p>
<p>Read <a href="/jawai-leopard-facts/">leopard facts</a>, <a href="/jawai-leopard-behaviour/">leopard behaviour</a> and <a href="/jawai-photography-tips/">photography tips</a>.</p>
HTML,
                'faq' => [
                    'Are spot patterns unique? | Yes, like fingerprints.',
                    'Which marks are best for ID? | Rosettes and whisker spots.',
                    'Do trackers know individual animals? | Often, yes.',
                ],
            ],
            [
                'slug' => 'reading-alarm-calls-on-safari', 'title' => 'Reading alarm calls on a leopard safari', 'img' => 'leopard-stalking',
                'intro' => 'Birds and animals warn each other when a leopard is near. How guides use alarm calls to find leopards.',
                'mt' => 'Reading Alarm Calls on a Leopard Safari: Peacock & Langur',
                'md' => 'Alarm calls from peacocks, langurs and deer can reveal a leopard nearby. How guides listen for them on a Jawai safari, and how you can too.',
                'body' => <<<'HTML'
<p>On a leopard safari, listening is as useful as looking. Many animals give loud warnings when a predator is close.</p>
<h2>What to listen for</h2>
<ul>
<li><strong>Peafowl:</strong> loud, repeated calls.</li>
<li><strong>Langurs:</strong> sharp barking calls.</li>
<li><strong>Deer and gazelle:</strong> sharp alarm barks and snorts.</li>
</ul>
<h2>How guides use them</h2>
<p>A guide may stop the engine, wait and listen, then move towards the direction of the calls. Silence from the jeep helps.</p>
<h2>Your part</h2>
<p>Keep still and quiet when your guide stops. Read <a href="/jawai-safari-etiquette/">safari etiquette</a> and <a href="/jawai-leopard-sighting-chances/">sighting chances</a>.</p>
HTML,
                'faq' => [
                    'Why do alarm calls matter? | They can show where a predator is.',
                    'Should I talk during a stop? | No. Stay quiet so the guide can listen.',
                    'Does it guarantee a sighting? | No, but it helps.',
                ],
            ],
            [
                'slug' => 'conservation-reserve-vs-national-park-vs-sanctuary', 'title' => 'Conservation reserve vs national park vs sanctuary', 'img' => 'ridge-sighting',
                'intro' => 'India has several protected-area types. What each one means, and where Jawai fits.',
                'mt' => 'Conservation Reserve vs National Park vs Sanctuary in India',
                'md' => 'Conservation reserve vs national park vs wildlife sanctuary in India: how they differ and why Jawai, a conservation reserve, allows people near leopards.',
                'body' => <<<'HTML'
<table>
<thead><tr><th>Type</th><th>Idea</th></tr></thead>
<tbody>
<tr><td>National park</td><td>Strict protection; very little human use</td></tr>
<tr><td>Wildlife sanctuary</td><td>Protected, with some regulated activities</td></tr>
<tr><td>Conservation reserve</td><td>Often government or community land, where people and wildlife share space</td></tr>
</tbody>
</table>
<h2>Where Jawai fits</h2>
<p>The Jawai Bandh Leopard Conservation Reserve is a <strong>conservation reserve</strong>, which is why local Rabari communities still live and graze animals around the leopards.</p>
<p>The exact legal rules differ by state and area; always follow local guidance. Read <a href="/jawai-bandh-leopard-conservation-reserve/">the reserve explained</a> and <a href="/is-jawai-a-national-park/">is Jawai a national park?</a></p>
HTML,
                'faq' => [
                    'Is Jawai a national park? | No, it is a conservation reserve.',
                    'Why do people live nearby? | The reserve category allows shared use of land.',
                    'Do rules differ? | Yes, by area and state. Follow local guidance.',
                ],
            ],
            [
                'slug' => 'jawai-safari-myths', 'title' => 'Jawai safari myths and facts', 'img' => 'leopard-basking',
                'intro' => 'Common beliefs about Jawai safaris, checked against what we actually see.',
                'mt' => 'Jawai Safari Myths & Facts: What Is True About Leopard Safaris',
                'md' => 'Jawai safari myths and facts: leopards are not guaranteed, safaris are not only for experts, and summer is not the best season. The honest answers.',
                'body' => <<<'HTML'
<h2>Myths and facts</h2>
<ul>
<li><strong>Myth:</strong> You will definitely see a leopard. <strong>Fact:</strong> Chances are good, but never guaranteed.</li>
<li><strong>Myth:</strong> Jawai is a national park. <strong>Fact:</strong> It is a conservation reserve.</li>
<li><strong>Myth:</strong> You need expensive camera gear. <strong>Fact:</strong> Binoculars are enough to enjoy it.</li>
<li><strong>Myth:</strong> Summer is the best season. <strong>Fact:</strong> October to March is more comfortable.</li>
<li><strong>Myth:</strong> It is only for experts. <strong>Fact:</strong> Families and first-timers enjoy it.</li>
</ul>
<p>Read <a href="/jawai-leopard-sighting-chances/">sighting chances</a>, <a href="/jawai-safari-tips-for-beginners/">tips for beginners</a> and <a href="/jawai-safari-faq/">the safari FAQ</a>.</p>
HTML,
                'faq' => [
                    'Is a sighting certain? | No.',
                    'Do I need a big camera? | No.',
                    'Is Jawai only for experts? | No.',
                ],
            ],
            [
                'slug' => 'jawai-with-teenagers', 'title' => 'Jawai with teenagers', 'img' => 'safari-jeep',
                'intro' => 'How to make a Jawai trip work for teenagers: photography, tracking skills and a bit of independence.',
                'mt' => 'Jawai with Teenagers: Safari Ideas for Teens & Families',
                'md' => 'Jawai with teenagers: photography, tracking, birdwatching and village visits. How to make a leopard safari engaging for teens and families.',
                'body' => <<<'HTML'
<p>Teenagers often enjoy Jawai when they have a role in the trip.</p>
<h2>Ideas</h2>
<ul>
<li>Let them be the family <strong>photographer</strong>; see <a href="/jawai-photography-tips/">photography tips</a>.</li>
<li>Give them <strong>binoculars</strong> and a bird checklist.</li>
<li>Ask the tracker to explain <a href="/reading-alarm-calls-on-safari/">alarm calls</a> and <a href="/how-to-identify-leopards-by-spots/">spot patterns</a>.</li>
<li>Join a <a href="/jawai-village-life-visit/">village visit</a>.</li>
</ul>
<h2>Rules</h2>
<p>Phones silent, no flash, stay seated. See <a href="/jawai-safari-etiquette/">safari etiquette</a>.</p>
<p>More: <a href="/jawai-with-kids/">Jawai with kids</a> and <a href="/jawai-family-trip-itinerary/">family itinerary</a>.</p>
HTML,
                'faq' => [
                    'Is it boring for teens? | Not usually, with photography and tracking to do.',
                    'Are phones allowed? | On silent, with no flash.',
                    'Which safari is best? | Either; evening is easier after a late morning.',
                ],
            ],
            [
                'slug' => 'jawai-weekend-trip-from-udaipur', 'title' => 'Weekend trip to Jawai from Udaipur', 'img' => 'granite-dome-dusk',
                'intro' => 'A two-night Jawai weekend from Udaipur: leave Friday, two safaris on Saturday, home on Sunday.',
                'mt' => 'Weekend Trip to Jawai from Udaipur: 2-Night Safari Plan',
                'md' => 'Weekend trip to Jawai from Udaipur: 115 km, 2.5 hours. Friday arrival, safaris on Saturday and a relaxed Sunday return. A simple plan.',
                'body' => <<<'HTML'
<table>
<thead><tr><th>Day</th><th>Plan</th></tr></thead>
<tbody>
<tr><td>Friday</td><td>Leave Udaipur by late morning (about 115 km). Arrive, rest, evening safari 4:00 to 7:00 PM.</td></tr>
<tr><td>Saturday</td><td>Morning safari 6:00 to 9:00 AM. Village or temple visit. Sunset at the dam.</td></tr>
<tr><td>Sunday</td><td>Optional early outing; drive back via <a href="/ranakpur-to-jawai/">Ranakpur</a>.</td></tr>
</tbody>
</table>
<p>See <a href="/udaipur-to-jawai-by-car/">Udaipur to Jawai by car</a>, <a href="/udaipur-to-jawai-taxi/">taxi</a> and <a href="/jawai-itinerary/">the 2-day itinerary</a>.</p>
HTML,
                'faq' => [
                    'How far is Jawai from Udaipur? | About 115 km.',
                    'Is a weekend enough? | Yes, with two or three safaris.',
                    'Should I stay overnight? | Yes, it is much more relaxed than a day trip.',
                ],
            ],
            [
                'slug' => 'jawai-weekend-trip-from-jodhpur', 'title' => 'Weekend trip to Jawai from Jodhpur', 'img' => 'granite-boulders',
                'intro' => 'A weekend plan for Jawai from Jodhpur: about 170 km, with two safaris and a relaxed return.',
                'mt' => 'Weekend Trip to Jawai from Jodhpur: 170 km, 2 Safaris Plan',
                'md' => 'Weekend trip to Jawai from Jodhpur: 170 km, about 3 to 3.5 hours via Pali. Friday arrival, two safaris on Saturday and Sunday return.',
                'body' => <<<'HTML'
<table>
<thead><tr><th>Day</th><th>Plan</th></tr></thead>
<tbody>
<tr><td>Friday</td><td>Drive about 170 km via Pali (3 to 3.5 hours); evening safari 4:00 to 7:00 PM.</td></tr>
<tr><td>Saturday</td><td>Morning safari 6:00 to 9:00 AM; rest; village visit; second safari or dam sunset.</td></tr>
<tr><td>Sunday</td><td>Breakfast and drive back to Jodhpur.</td></tr>
</tbody>
</table>
<p>See <a href="/jodhpur-to-jawai/">Jodhpur to Jawai</a>, <a href="/jawai-to-jodhpur/">Jawai to Jodhpur</a> and <a href="/jawai-weekend-trip-from-udaipur/">weekend from Udaipur</a>.</p>
HTML,
                'faq' => [
                    'How far is Jodhpur from Jawai? | About 170 km.',
                    'How long is the drive? | Three to three and a half hours.',
                    'Is a weekend enough? | Yes.',
                ],
            ],
            [
                'slug' => 'offbeat-places-in-rajasthan-jawai', 'title' => 'Offbeat places in Rajasthan: Jawai', 'img' => 'sunset-valley',
                'intro' => 'Beyond the famous forts: why Jawai is one of Rajasthan\'s best offbeat destinations for wildlife and rural life.',
                'mt' => 'Offbeat Places in Rajasthan: Why Jawai Is Worth a Detour',
                'md' => 'Offbeat places in Rajasthan: Jawai offers leopards on granite hills, a lake, Rabari villages and quiet roads, an easy detour from Udaipur or Jodhpur.',
                'body' => <<<'HTML'
<p>Rajasthan's famous cities draw crowds. Jawai is a quieter side of the state.</p>
<h2>What makes it offbeat</h2>
<ul>
<li>Leopards on open granite hills.</li>
<li>A quiet lake with birds.</li>
<li>Rabari villages and small temples.</li>
<li>Few visitors compared with the big cities.</li>
</ul>
<h2>How to fit it in</h2>
<p>It sits roughly between Udaipur (115 km) and Jodhpur (170 km). See <a href="/jawai-road-trip-rajasthan/">a Rajasthan road trip with Jawai</a>.</p>
<p>Read <a href="/things-to-do-in-jawai/">things to do in Jawai</a> and <a href="/where-is-jawai/">where is Jawai</a>.</p>
HTML,
                'faq' => [
                    'Is Jawai touristy? | No, it is quiet compared with the big cities.',
                    'How many days? | Two to three.',
                    'Best time? | October to March.',
                ],
            ],
            [
                'slug' => 'places-to-visit-near-sumerpur', 'title' => 'Places to visit near Sumerpur', 'img' => 'landscape1',
                'intro' => 'Sumerpur is the nearest town to Jawai. Places to see around it: the Jawai Dam, leopard hills, temples and Ranakpur.',
                'mt' => 'Places to Visit Near Sumerpur: Jawai Dam & Leopard Hills',
                'md' => 'Places to visit near Sumerpur, Rajasthan: Jawai Dam, leopard safaris in Bera, hill temples and Ranakpur (about 48 km from Bera).',
                'body' => <<<'HTML'
<p>Sumerpur is the town closest to Jawai, and its railway stop is called Sumerpur Jawai Bandh.</p>
<h2>What to see</h2>
<ul>
<li><a href="/jawai/jawai-dam/">Jawai Dam</a> for water birds and sunsets.</li>
<li><a href="/jawai-leopard-safari/">Leopard safari</a> in the hills around Bera, about 18 km from the station.</li>
<li><a href="/temples-near-jawai/">Hill temples</a> such as Dev Giri.</li>
<li><a href="/ranakpur-to-jawai/">Ranakpur</a>, about 48 km from Bera.</li>
</ul>
<p>Read <a href="/jawai-bandh-station-to-bera/">station to Bera</a> and <a href="/places-to-visit-near-falna/">places near Falna</a>.</p>
HTML,
                'faq' => [
                    'What is near Sumerpur? | The Jawai Dam, leopard hills, temples and Ranakpur.',
                    'How far is Bera? | About 18 km from the station.',
                    'Is Sumerpur on the railway? | Yes, Sumerpur Jawai Bandh (JWB).',
                ],
            ],
            [
                'slug' => 'places-to-visit-near-falna', 'title' => 'Places to visit near Falna', 'img' => 'bandh-shoreline',
                'intro' => 'Falna is a railway junction about 37 km from Bera. What to see nearby, from leopard hills to Ranakpur.',
                'mt' => 'Places to Visit Near Falna, Rajasthan: Jawai, Ranakpur & More',
                'md' => 'Places to visit near Falna, Rajasthan: Jawai leopard hills (about 37 km), the Jawai Dam, hill temples and Ranakpur. Planning from the station.',
                'body' => <<<'HTML'
<p>Falna (station code FA) is a junction with more train choices than the smaller stops nearby.</p>
<h2>What to see</h2>
<ul>
<li><a href="/jawai-leopard-safari/">Jawai leopard hills</a> near Bera, about 37 km.</li>
<li><a href="/jawai/jawai-dam/">Jawai Dam</a>.</li>
<li><a href="/temples-near-jawai/">Temples</a> in the hills.</li>
<li><a href="/ranakpur-to-jawai/">Ranakpur</a>.</li>
</ul>
<p>Read <a href="/falna-to-jawai/">Falna to Jawai</a>, <a href="/jawai-by-train/">Jawai by train</a> and <a href="/places-to-visit-near-sumerpur/">places near Sumerpur</a>.</p>
HTML,
                'faq' => [
                    'How far is Jawai from Falna? | About 37 km to Bera.',
                    'Is Falna a good station for Jawai? | Yes, it has more trains than the nearer stop.',
                    'What is nearby? | Jawai Dam, leopard hills, temples and Ranakpur.',
                ],
            ],
            [
                'slug' => 'sumerpur-jawai-bandh-to-udaipur', 'title' => 'Sumerpur Jawai Bandh to Udaipur', 'img' => 'safari1',
                'intro' => 'From Sumerpur Jawai Bandh station to Udaipur: road distance, time and the best way to travel.',
                'mt' => 'Sumerpur Jawai Bandh to Udaipur: Distance, Time & How to Go',
                'md' => 'Sumerpur Jawai Bandh to Udaipur: Udaipur is about 115 km from Bera, with the station about 18 km before. Time by road and how to arrange a car.',
                'body' => <<<'HTML'
<p>The station is about <strong>18 km</strong> from Bera, and Udaipur is about <strong>115 km</strong> from Bera, so expect a drive of around <strong>two and a half to three hours</strong> in total.</p>
<h2>How to go</h2>
<ul>
<li>Arrange a taxi in advance; see <a href="/udaipur-to-jawai-taxi/">Udaipur to Jawai taxi</a>.</li>
<li>Check train or bus options from nearby towns; timetables change.</li>
</ul>
<p>Read <a href="/jawai-to-udaipur/">Jawai to Udaipur</a> and <a href="/jawai-bandh-station-to-bera/">station to Bera</a>.</p>
HTML,
                'faq' => [
                    'How far is Udaipur from Jawai Bandh station? | Around 100 to 130 km by road, roughly 2.5 to 3 hours.',
                    'Is there a taxi at the station? | Not reliably. Book in advance.',
                    'Is there a direct train? | Check the Indian Railways timetable.',
                ],
            ],
            [
                'slug' => 'falna-to-jawai', 'title' => 'Falna to Jawai: distance and how to go', 'img' => 'granite-dome-dusk',
                'intro' => 'Falna to Jawai (Bera) is about 37 km. How to arrange the last stretch after your train.',
                'mt' => 'Falna to Jawai: 37 km Distance, Time & Taxi Tips',
                'md' => 'Falna to Jawai is about 37 km to Bera. Arrange a car in advance, plan around the 4:00 PM or 6:00 AM safari, and leave early for trains.',
                'body' => <<<'HTML'
<p>Falna (FA) to Bera is about <strong>37 km</strong>, a drive of roughly 45 minutes to an hour.</p>
<h2>Tips</h2>
<ul>
<li>Book a car before you arrive.</li>
<li>Give your driver the train number and arrival time.</li>
<li>Arrive in daylight for the evening safari at 4:00 PM, or rest for the 6:00 AM safari.</li>
</ul>
<p>Leaving, allow plenty of time before your train. Read <a href="/jawai-by-train/">Jawai by train</a>, <a href="/places-to-visit-near-falna/">places near Falna</a> and <a href="/jawai-bandh-station-to-bera/">Jawai Bandh station to Bera</a>.</p>
HTML,
                'faq' => [
                    'How far is Falna from Jawai? | About 37 km to Bera.',
                    'How long does it take? | Roughly 45 minutes to an hour.',
                    'Do I need to book a car? | Yes, in advance.',
                ],
            ],
            [
                'slug' => 'jawai-wildlife-lovers-trip-plan', 'title' => 'A wildlife lover\'s trip plan for Jawai', 'img' => 'bird1',
                'intro' => 'A three-day plan for people who care about animals more than comfort: leopards, birds, crocodiles and quiet.',
                'mt' => 'Wildlife Lover\'s Trip Plan for Jawai: 3 Days',
                'md' => 'A wildlife lover\'s trip plan for Jawai: four safaris, a dam birding drive and a day to watch quietly. Leopards, birds and crocodiles over three days.',
                'body' => <<<'HTML'
<table>
<thead><tr><th>Day</th><th>Plan</th></tr></thead>
<tbody>
<tr><td>1</td><td>Arrive; evening <a href="/jawai-evening-safari/">leopard safari</a></td></tr>
<tr><td>2</td><td>Morning safari; <a href="/safaris/dam-birding-safari/">dam birding drive</a>; evening safari</td></tr>
<tr><td>3</td><td>Early <a href="/jawai-morning-safari/">morning safari</a>; breakfast and depart</td></tr>
</tbody>
</table>
<h2>What to take</h2>
<p>Binoculars, a field guide or bird app, a notebook and warm layers in winter.</p>
<p>Read <a href="/jawai-wildlife-calendar/">wildlife calendar</a>, <a href="/jawai-animals/">animals of Jawai</a> and <a href="/jawai-birdwatching-checklist/">birdwatching checklist</a>.</p>
HTML,
                'faq' => [
                    'How many safaris should I do? | Four or five over three days.',
                    'Is there a bird-focused drive? | Yes, the dam birding safari.',
                    'Is a sighting guaranteed? | No.',
                ],
            ],
        ];
    }
}
