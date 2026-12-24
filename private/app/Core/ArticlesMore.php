<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Longer versions of the guides people search for most (2.24.0): extra sections and FAQs added to the
 * existing pages. The owner's own edits are kept, because text is added rather than replaced.
 * Sunrise and sunset are calculated for Bera (mid-month, rounded). Ranakpur and Kumbhalgarh hours are the
 * commonly published ones, always given with "check before you go".
 */
final class ArticlesMore
{
    /** Corrections to text already on the pages: slug (or '*') => [[from, to], …] */
    public const FIXES = [
        'ranakpur-to-jawai' => [
            ['<li>Leave Udaipur early. Ranakpur is on the way.</li>', '<li>Leave Udaipur by about 9:30 AM and take the Ranakpur road.</li>'],
            ['<li>Visit the temple in the morning, when it is quieter. Check the visiting hours and dress code before you go.</li>', '<li>Reach the temple for around noon: visitors who are not there to worship are usually admitted from 12 noon to 5 PM. Check the hours before you go.</li>'],
            ['Yes if you start early; temple in the morning, evening safari from 4:00 PM.', 'Yes. Be at the temple when it opens to visitors, usually 12 noon, and leave by about 1:45 PM for the 4:00 PM safari.'],
            ['Take the 6:00 AM morning safari, have breakfast and drive to Ranakpur, then continue to Udaipur in the afternoon.', 'Take the 6:00 AM morning safari, have breakfast and drive to Ranakpur for noon, then continue to Udaipur in the afternoon. This is the easier direction, because nothing is waiting for you at 4:00 PM.'],
        ],
        'udaipur-to-jawai' => [
            ['Visit one or both and reach Jawai by mid-afternoon for the 4:00 PM safari.', 'Visit one of them on the way and reach Jawai by mid-afternoon for the 4:00 PM safari. Ranakpur usually admits visitors from 12 noon, so doing both in one day means taking the safari the next morning instead.'],
        ],
        'kumbhalgarh-to-jawai' => [
            ['visit Kumbhalgarh in the morning, continue past Ranakpur and reach Jawai for the evening safari.', 'be at the fort when it opens, leave by about 11:30 AM and drive straight to Jawai for the evening safari.'],
        ],
        'jawai-distance-from-major-cities' => [
            ['<td>7 to 8 hours</td>', '<td>6 to 7 hours</td>'],
            ['<td>12 hours or more (most people fly or take a train)</td>', '<td>11 to 12 hours (most people fly or take a train)</td>'],
            ['<td>14 hours or more (fly to Udaipur instead)</td>', '<td>13 to 14 hours (fly to Udaipur instead)</td>'],
        ],
        'private-vs-shared-jawai-safari' => [
            ['Private and shared 4x4 gypsy safaris both run in Jawai. How they differ and which suits your group.', 'How a private jeep differs from a seat in a shared one, what each means on the day, and why we run private jeeps only.'],
            ['You can go out in a jeep of your own, or share a jeep with other guests.', 'Some operators in Jawai sell single seats in a shared jeep; others give you the whole vehicle. <strong>We run private jeeps only.</strong> Here is the difference.'],
            ['Solo travellers may prefer a shared jeep to share the cost. Ask for the current options when you enquire.', 'If you are travelling alone, the jeep price is the same as for a group, so ask friends or fellow guests at your hotel to join you.'],
            ['Yes, ask for the current shared options when you enquire.', 'No. Every safari with us is in a private jeep for your group of up to six guests.'],
        ],
        'jawai-safari-for-solo-travellers' => [
            ['A private jeep is priced per vehicle, so a shared jeep can be cheaper for one person. Ask about <a href="/private-vs-shared-jawai-safari/">shared options</a>.', 'Our jeeps are private and priced per vehicle, so the cost is the same for one guest or six. If you meet other guests at your hotel, you can book one jeep together. See <a href="/private-vs-shared-jawai-safari/">private or shared</a>.'],
            ['Ask about shared jeep options when you enquire.', 'We do not sell single seats; the whole jeep is yours. You are welcome to bring other travellers along.'],
        ],
        'jawai-leopard-safari-cost-per-person' => [
            ['<li>Ask about shared options; see <a href="/private-vs-shared-jawai-safari/">private or shared?</a></li>', '<li>Book one jeep together with friends or another family; see <a href="/private-vs-shared-jawai-safari/">private or shared?</a></li>'],
        ],
    ];

    /** Meta descriptions that promised shared jeeps. */
    public const META = [
        'private-vs-shared-jawai-safari' => 'Private or shared Jawai safari? Compare privacy, pace and cost of a private 4x4 gypsy and a seat in a shared jeep, and see what suits your group.',
        'jawai-safari-for-solo-travellers' => 'Visiting Jawai alone? Tips for solo travellers: getting there, how the jeep price works, staying safe and making the most of a short stay.',
    ];

    private const SUN = '<table>
<thead><tr><th>Month</th><th>Sunrise</th><th>Sunset</th></tr></thead>
<tbody>
<tr><td>January</td><td>7:20 AM</td><td>6:10 PM</td></tr>
<tr><td>February</td><td>7:10 AM</td><td>6:30 PM</td></tr>
<tr><td>March</td><td>6:45 AM</td><td>6:45 PM</td></tr>
<tr><td>April</td><td>6:15 AM</td><td>7:00 PM</td></tr>
<tr><td>May</td><td>5:50 AM</td><td>7:15 PM</td></tr>
<tr><td>June</td><td>5:45 AM</td><td>7:30 PM</td></tr>
<tr><td>July</td><td>5:55 AM</td><td>7:30 PM</td></tr>
<tr><td>August</td><td>6:10 AM</td><td>7:15 PM</td></tr>
<tr><td>September</td><td>6:20 AM</td><td>6:45 PM</td></tr>
<tr><td>October</td><td>6:35 AM</td><td>6:10 PM</td></tr>
<tr><td>November</td><td>6:50 AM</td><td>5:50 PM</td></tr>
<tr><td>December</td><td>7:15 AM</td><td>5:50 PM</td></tr>
</tbody>
</table>';

    /** slug => ['body' => HTML added after the existing sections, 'faq' => extra "Question | Answer" lines] */
    public static function rows(): array
    {
        $sun = self::SUN;
        return [
            'udaipur-to-jawai' => ['body' => <<<'HTML'
<h2>Two routes from Udaipur</h2>
<table>
<thead><tr><th>Route</th><th>What it is like</th><th>Choose it if</th></tr></thead>
<tbody>
<tr><td>Highway: Gogunda, Pindwara and Nana</td><td>Mostly NH27, then smaller roads to Bera. The quicker way</td><td>You have a safari at 4:00 PM or luggage and children on board</td></tr>
<tr><td>Hills: Ranakpur and Sadri</td><td>Slower, with bends through the Aravalli hills, and the Jain temple on the way</td><td>You have most of the day and want to stop</td></tr>
</tbody>
</table>
<p>Before you start, type <strong>Bera</strong> into your maps app, not only "Jawai" or "Jawai Dam". The dam is a large lake with roads on several sides, and a pin on the wrong bank can add a long detour. Your hotel can send you its exact location.</p>
<h2>What time to leave Udaipur</h2>
<table>
<thead><tr><th>You want</th><th>Leave Udaipur</th></tr></thead>
<tbody>
<tr><td>Evening safari the same day, direct drive</td><td>By 11:30 AM</td></tr>
<tr><td>Ranakpur on the way, then the evening safari</td><td>By about 9:30 AM</td></tr>
<tr><td>Morning safari at 6:00 AM</td><td>The afternoon before, and sleep near Bera</td></tr>
</tbody>
</table>
<p>We do not advise leaving Udaipur at 3:00 AM for the morning safari. You would drive dark country roads, with cattle and unlit vehicles, and start the drive already tired.</p>
<h2>Before you book the cab</h2>
<ul>
<li>Agree whether the price is one way or includes the driver's return.</li>
<li>If the car waits overnight, ask about the driver's stay and food.</li>
<li>Say that you may stop at Ranakpur, so the driver plans the right road.</li>
<li>Save an offline map: the phone signal can drop on the last stretch.</li>
</ul>
<p>We run the safari only and do not arrange cabs. More detail is in <a href="/udaipur-to-jawai-taxi/">Udaipur to Jawai by taxi</a>.</p>
HTML, 'faq' => ['Which road is faster from Udaipur to Jawai? | The highway through Gogunda and Pindwara is usually quicker. The road through Ranakpur and Sadri is slower but passes the Jain temple.', 'What should I type in Google Maps for the safari area? | Search for Bera, Rajasthan, or use the exact location your hotel sends. "Jawai Dam" can point to the other side of the lake.']],

            'ahmedabad-to-jawai' => ['body' => <<<'HTML'
<h2>Car or train from Ahmedabad?</h2>
<table>
<thead><tr><th></th><th>Car</th><th>Train to Falna or Jawai Bandh</th></tr></thead>
<tbody>
<tr><td>Best for</td><td>Families and groups of four to six</td><td>Couples, solo travellers, anyone tired of driving</td></tr>
<tr><td>Time</td><td>5 to 6 hours with a stop</td><td>Depends on the train; add 30 to 50 minutes by car at the end</td></tr>
<tr><td>You control</td><td>The start time and stops</td><td>Less, but you arrive rested</td></tr>
<tr><td>Plan ahead</td><td>Fuel, a second driver if possible</td><td>Seat reservation and a car from the station</td></tr>
</tbody>
</table>
<h2>The drive, step by step</h2>
<ol>
<li><strong>Ahmedabad to Palanpur:</strong> the longest easy stretch. Leave before the morning traffic.</li>
<li><strong>Palanpur to Abu Road:</strong> you cross from Gujarat into Rajasthan and the hills begin. A good place for a break.</li>
<li><strong>Abu Road to Bera:</strong> continue north past Pindwara, then take the smaller roads to Bera. Keep some time in hand here.</li>
</ol>
<p>To be ready for the 4:00 PM safari, leave Ahmedabad by <strong>about 8:00 AM</strong>. That allows six hours of driving, lunch and a short rest.</p>
<h2>Long weekends and Diwali</h2>
<p>Jawai is a favourite Gujarat getaway, so Diwali week, Christmas to New Year and any three-day weekend fill first. Book the safari and the room together, one to two weeks ahead or earlier. If your dates are flexible, a Sunday to Tuesday trip is calmer than Friday to Sunday.</p>
<h2>Adding Mount Abu</h2>
<p><a href="/mount-abu-to-jawai/">Mount Abu</a> is about 99 km from Bera and close to the Ahmedabad road, so it fits on the way there or back. One night in Mount Abu and two in Jawai makes a comfortable four-day trip.</p>
HTML, 'faq' => ['What time should I leave Ahmedabad for the evening safari? | By about 8:00 AM. The drive takes five to six hours, and the evening safari starts at 4:00 PM.', 'Can I do Jawai in one day from Ahmedabad? | It is not practical: ten to twelve hours of driving for one safari. Stay at least one night and take an evening and a morning drive.']],

            'jodhpur-to-jawai' => ['body' => <<<'HTML'
<h2>The road from Jodhpur</h2>
<p>The drive is in two parts. Jodhpur to <strong>Pali</strong> is flat and open. After Pali you continue south towards Sumerpur, the first hills appear, and the last part to Bera is on smaller roads between villages and fields. Pali is the natural halfway stop for tea and fuel.</p>
<h2>What time to leave Jodhpur</h2>
<table>
<thead><tr><th>Plan</th><th>Leave Jodhpur</th></tr></thead>
<tbody>
<tr><td>Evening safari the same day</td><td>By 11:00 AM</td></tr>
<tr><td>A morning at Mehrangarh Fort first</td><td>By noon at the latest, or take the safari next morning</td></tr>
<tr><td>Morning safari</td><td>The day before</td></tr>
</tbody>
</table>
<h2>Jodhpur, Jawai, Udaipur: the order that works</h2>
<p>Jawai sits between the two cities, so it makes a better stop than a return trip. A simple five-day version:</p>
<ol>
<li><strong>Day 1:</strong> Jodhpur, the fort and the old city.</li>
<li><strong>Day 2:</strong> drive to Jawai, evening safari.</li>
<li><strong>Day 3:</strong> morning safari, the dam and a hill temple, evening safari.</li>
<li><strong>Day 4:</strong> morning safari, then Udaipur, with Ranakpur on the way.</li>
<li><strong>Day 5:</strong> Udaipur.</li>
</ol>
<p>You drive about 170 km on one day and 115 km on the other, and you never retrace your route. If you fly, look for a ticket into Jodhpur and out of Udaipur.</p>
<h2>Is a day trip from Jodhpur possible?</h2>
<p>It means more than six hours in the car for one three-hour safari, with the way back in the dark. We suggest one night at least. The <a href="/jawai-weekend-trip-from-jodhpur/">weekend plan from Jodhpur</a> shows how two nights work.</p>
HTML, 'faq' => ['What time should I leave Jodhpur for the evening safari? | By about 11:00 AM. The drive takes three to three and a half hours and the safari starts at 4:00 PM.', 'Can I travel from Jodhpur to Udaipur via Jawai? | Yes, and it is the best way to include Jawai: about 170 km from Jodhpur, then about 115 km to Udaipur.']],

            'jaipur-to-jawai' => ['body' => <<<'HTML'
<h2>Which way is best from Jaipur?</h2>
<table>
<thead><tr><th>Option</th><th>Good for</th><th>Keep in mind</th></tr></thead>
<tbody>
<tr><td>Drive in one day</td><td>Groups with two drivers or a hired car</td><td>6 to 7 hours without long stops; the evening safari is only realistic with a very early start</td></tr>
<tr><td>Drive with a night in Pushkar or Ajmer</td><td>A relaxed holiday</td><td>Uses one more day, but you reach Jawai fresh</td></tr>
<tr><td>Train to Falna</td><td>Couples and solo travellers</td><td>Reserve seats early and arrange a car for the last 37 km</td></tr>
<tr><td>Fly to Udaipur or Jodhpur</td><td>Travellers connecting through another city</td><td>With airport time and the road, it is not much faster than driving</td></tr>
</tbody>
</table>
<h2>Timing the day</h2>
<p>For the 4:00 PM safari on the same day, you need to leave Jaipur by <strong>about 7:00 AM</strong> and keep stops short. If you leave after 9:00 AM, plan dinner and an early night instead, and take the 6:00 AM safari. It is the better drive to start with than one you reach late and tired.</p>
<h2>A seven-day Rajasthan route with Jawai</h2>
<ol>
<li><strong>Days 1 and 2:</strong> Jaipur.</li>
<li><strong>Day 3:</strong> Pushkar or Ajmer on the way south.</li>
<li><strong>Days 4 and 5:</strong> Jawai, with three safaris.</li>
<li><strong>Days 6 and 7:</strong> Udaipur, 2.5 hours from Jawai, and home from its airport.</li>
</ol>
<p>This route goes one way, so nobody sits through the long road back to Jaipur. If you would rather include Jodhpur, see the <a href="/jodhpur-to-jawai/">Jodhpur to Jawai</a> guide.</p>
<h2>Jawai or Ranthambore from Jaipur?</h2>
<p>Ranthambore is much closer to Jaipur and is about tigers. Jawai is further and is about leopards on open rock. If you have only two days from Jaipur, Ranthambore is the easier trip. With five days or more, Jawai fits well on the way to Udaipur. The full comparison is in <a href="/jawai-vs-ranthambore/">Jawai vs Ranthambore</a>.</p>
HTML, 'faq' => ['What time should I leave Jaipur to reach Jawai for the evening safari? | By about 7:00 AM. The drive takes six to seven hours and the evening safari starts at 4:00 PM.', 'Is it better to visit Jawai from Jaipur or Udaipur? | Udaipur is much closer, about 2.5 hours by car. From Jaipur, include Jawai on the way to Udaipur instead of making a return trip.']],

            'mumbai-to-jawai' => ['body' => <<<'HTML'
<h2>Flight, train or car: compared</h2>
<table>
<thead><tr><th></th><th>Fly to Udaipur</th><th>Overnight train</th><th>Drive</th></tr></thead>
<tbody>
<tr><td>Door to door</td><td>About 7 to 8 hours</td><td>One night</td><td>Two days with a stop</td></tr>
<tr><td>Usually suits</td><td>Short trips, families</td><td>Lower budgets, light luggage</td><td>Longer holidays with several stops</td></tr>
<tr><td>Last stretch</td><td>130 km by cab</td><td>18 or 37 km by cab</td><td>None</td></tr>
<tr><td>Book first</td><td>Flight, then cab</td><td>Train seats, as they fill early</td><td>A night in Ahmedabad</td></tr>
</tbody>
</table>
<h2>A three-day weekend from Mumbai</h2>
<ol>
<li><strong>Friday:</strong> morning flight to Udaipur, drive to Jawai (2.5 to 3 hours), lunch, evening safari at 4:00 PM.</li>
<li><strong>Saturday:</strong> morning safari, breakfast, the dam or a hill temple, rest, evening safari.</li>
<li><strong>Sunday:</strong> last morning safari, breakfast, leave by 10:30 AM for an afternoon flight from Udaipur.</li>
</ol>
<p>That is four safaris in one long weekend. For the Friday safari your flight should land by <strong>about noon</strong>. If it lands later, start with the Saturday morning drive.</p>
<h2>Booking order</h2>
<ol>
<li>Ask us if the jeep is free on your dates.</li>
<li>Book the flight or train.</li>
<li>Book your stay near Bera.</li>
<li>Arrange the cab from Udaipur, through your hotel or a taxi company.</li>
</ol>
<p>Flight schedules change with the season, so check that the return flight leaves in the afternoon or evening. A noon departure means missing the last morning safari.</p>
<h2>If you have more time</h2>
<p>Add two nights in Udaipur at the end. The lakes and palaces are a good contrast after early mornings in the hills, and you are already at the right airport.</p>
HTML, 'faq' => ['Is a weekend enough for Jawai from Mumbai? | Yes, if you fly. A Friday to Sunday trip through Udaipur gives time for three or four safaris.', 'By what time should my flight land in Udaipur for the evening safari? | By about noon. The drive takes 2.5 to 3 hours and the evening safari starts at 4:00 PM.']],

            'delhi-to-jawai' => ['body' => <<<'HTML'
<h2>Flight or overnight train?</h2>
<p>Both get you to a leopard safari within a day of leaving Delhi. The choice comes down to time and comfort.</p>
<table>
<thead><tr><th></th><th>Flight to Udaipur</th><th>Overnight train</th></tr></thead>
<tbody>
<tr><td>Leave Delhi</td><td>Morning</td><td>Evening</td></tr>
<tr><td>First safari</td><td>4:00 PM the same day, if you land by about noon</td><td>4:00 PM the next day</td></tr>
<tr><td>Last stretch</td><td>130 km, 2.5 to 3 hours</td><td>37 km from Falna, 18 km from Jawai Bandh</td></tr>
<tr><td>Watch out for</td><td>Fog delays in Delhi in December and January</td><td>Seats that sell out before holidays</td></tr>
</tbody>
</table>
<h2>Winter fog: plan for it</h2>
<p>The best months for Jawai are also the foggy months in Delhi. Early morning flights and trains can run late from late December to mid-January. If you travel then, choose a flight later in the morning, do not book a safari for the same afternoon unless you are happy to lose it, and stay two nights so one delay does not cost you the trip. Tell us if you are running late and we will see what can be moved.</p>
<h2>Coming home</h2>
<p>Take the 6:00 AM safari on your last day, have breakfast, and leave Bera by about 10:30 AM. You will reach Udaipur airport in the early afternoon. For the train, ask your hotel to book the car to the station the evening before, because taxis are few in the villages.</p>
<h2>Is it worth coming from Delhi just for Jawai?</h2>
<p>For two or three nights, yes, if leopards are your reason to travel. If this is your first Rajasthan trip, combine Jawai with Udaipur or Jodhpur: see the <a href="/jawai-road-trip-rajasthan/">Rajasthan road trip with Jawai</a>.</p>
HTML, 'faq' => ['Does fog affect a Delhi to Jawai trip? | It can. Flights and trains from Delhi are often delayed from late December to mid-January, so allow spare time before your first safari.', 'How many days do I need for Jawai from Delhi? | Three days and two nights is comfortable and gives you three or four safaris.']],

            'jawai-distance-from-major-cities' => ['body' => <<<'HTML'
<h2>Which "Jawai" is your map measuring to?</h2>
<p>Distances to Jawai differ from website to website, often by 20 km or more. The reason is simple: Jawai is an area, not a town. Some sites measure to the dam wall near Sumerpur, some to Jawai Bandh railway station and some to a hotel. We measure to <strong>Bera</strong>, the village in the middle of the leopard hills. The railway station at Sumerpur Jawai Bandh is about 18 km from Bera.</p>
<h2>Airports and stations</h2>
<table>
<thead><tr><th>From</th><th>Road distance to Bera</th><th>Time by car</th></tr></thead>
<tbody>
<tr><td><a href="/udaipur-airport-to-jawai/">Udaipur Airport (UDR)</a></td><td>about 130 km</td><td>2.5 to 3 hours</td></tr>
<tr><td><a href="/jodhpur-airport-to-jawai/">Jodhpur Airport (JDH)</a></td><td>about 175 km</td><td>about 3.5 hours</td></tr>
<tr><td><a href="/falna-to-jawai/">Falna station (FA)</a></td><td>about 37 km</td><td>about 50 minutes</td></tr>
<tr><td><a href="/jawai-bandh-station-to-bera/">Sumerpur Jawai Bandh station (JWB)</a></td><td>about 18 km</td><td>about 30 minutes</td></tr>
</tbody>
</table>
<h2>Can you make the 4:00 PM safari?</h2>
<table>
<thead><tr><th>Driving from</th><th>Leave by</th></tr></thead>
<tbody>
<tr><td>Udaipur</td><td>11:30 AM</td></tr>
<tr><td>Jodhpur</td><td>11:00 AM</td></tr>
<tr><td>Ahmedabad</td><td>8:00 AM</td></tr>
<tr><td>Jaipur</td><td>7:00 AM</td></tr>
<tr><td>Delhi or Mumbai</td><td>Fly to Udaipur and land by noon</td></tr>
</tbody>
</table>
<p>These times include a meal stop and a short rest. If you cannot make it, do not rush: start with the 6:00 AM safari the next day.</p>
HTML, 'faq' => ['Why do websites show different distances to Jawai? | Jawai is an area, not one town. Some measure to the dam or the railway station; our figures are to Bera, the village in the leopard hills.', 'How far is Jawai from Udaipur airport? | About 130 km by road, two and a half to three hours by car.']],

            'nearest-city-to-jawai' => ['body' => <<<'HTML'
<h2>What you will find in each place</h2>
<ul>
<li><strong>Bera:</strong> the village in the leopard hills. Stays nearby, small shops and simple food. Do not rely on finding everything here.</li>
<li><strong>Sumerpur and Sheoganj:</strong> market towns side by side, and the closest place for everyday shopping, medicines and cash.</li>
<li><strong>Falna:</strong> a railway town. Useful for trains.</li>
<li><strong>Pali:</strong> the district headquarters, on the road to Jodhpur.</li>
<li><strong>Udaipur and Jodhpur:</strong> full cities with airports, large hospitals and every kind of hotel.</li>
</ul>
<h2>Do your shopping before the hills</h2>
<p>Buy medicines, memory cards, batteries, baby food and warm clothes in Udaipur or Jodhpur, or at the latest in Sumerpur. Fill the fuel tank there too. Carry some cash, as small shops may not take cards. See <a href="/jawai-mobile-network-and-cash/">mobile network and cash in Jawai</a>.</p>
<h2>Udaipur or Jodhpur as your gateway?</h2>
<table>
<thead><tr><th></th><th>Udaipur</th><th>Jodhpur</th></tr></thead>
<tbody>
<tr><td>Drive to Bera</td><td>about 2.5 hours</td><td>3 to 3.5 hours</td></tr>
<tr><td>On the way</td><td>Ranakpur, and Kumbhalgarh with a detour</td><td>Pali</td></tr>
<tr><td>City itself</td><td>Lakes and palaces</td><td>Mehrangarh Fort and the blue old city</td></tr>
<tr><td>Next stop</td><td>Mount Abu or Chittorgarh</td><td>Jaisalmer and the desert</td></tr>
</tbody>
</table>
<p>The best answer is often both: arrive through one city and leave through the other. Jawai is between them, so you never drive the same road twice.</p>
HTML, 'faq' => ['Which town is closest to the Jawai leopard area? | Sumerpur, with Sheoganj beside it, is the closest market town. The leopard hills are around the village of Bera.', 'Is Udaipur or Jodhpur better for Jawai? | Udaipur is closer, about 115 km against about 170 km. Jodhpur makes sense if you are coming from Jaisalmer or the desert.']],

            'jawai-by-train' => ['body' => <<<'HTML'
<h2>Falna or Jawai Bandh: how to decide</h2>
<p>Look at the arrival time first, not the distance. The difference between the two stations is only about 20 minutes by car, but a train that arrives at 3:00 AM costs you a night's sleep. Search with both station codes, <strong>FA</strong> and <strong>JWB</strong>, for the same date and take the one that arrives between early morning and early afternoon.</p>
<table>
<thead><tr><th>Your train arrives</th><th>What to plan</th></tr></thead>
<tbody>
<tr><td>Before 5:00 AM</td><td>Rest first; do not book the 6:00 AM safari that day, as trains run late</td></tr>
<tr><td>Morning</td><td>Check in, rest, evening safari at 4:00 PM</td></tr>
<tr><td>Before 2:00 PM</td><td>Evening safari is still comfortable</td></tr>
<tr><td>After 2:30 PM</td><td>Start with the morning safari next day</td></tr>
</tbody>
</table>
<h2>At the station</h2>
<ul>
<li>These are small stations and stops are short. Be at the door with your bags a few minutes early.</li>
<li>Announcements at night are easy to miss. Set an alarm for 20 minutes before arrival and follow the train on your phone.</li>
<li>Ask your hotel to send a driver and share your train number, so the driver can see delays.</li>
<li>Save the driver's number offline.</li>
</ul>
<h2>Reservations</h2>
<p>Seats go early for Diwali, Christmas, New Year and long weekends. Book as soon as your dates are fixed, and check our availability first, so you do not hold tickets for a day when jeeps are full. Timetables and stops change, so use the official Indian Railways website or app for the current ones.</p>
<h2>The way back</h2>
<p>After the morning safari you are free by about 9:00 AM. A train after 11:30 AM from Falna, or after 11:00 AM from Jawai Bandh, leaves time for breakfast and packing.</p>
HTML, 'faq' => ['What are the station codes for Jawai? | JWB for Sumerpur Jawai Bandh, about 18 km from Bera, and FA for Falna, about 37 km away.', 'Can I go straight from the train to the safari? | For the evening safari, yes, if you arrive by about 2:00 PM. Avoid booking the 6:00 AM safari on the day you arrive, because trains can be late.']],

            'ranakpur-to-jawai' => ['body' => <<<'HTML'
<h2>Visiting hours: the thing most people get wrong</h2>
<p>The main temple at Ranakpur is a living place of worship, and mornings are kept for prayer. Visitors who are not there to worship are usually admitted from <strong>about 12 noon to 5 PM</strong>. If you arrive at 9:00 AM you may wait three hours. Hours and tickets can change, so check before you go.</p>
<h2>A day that works</h2>
<table>
<thead><tr><th>Time</th><th>Udaipur to Jawai with Ranakpur</th></tr></thead>
<tbody>
<tr><td>9:30 AM</td><td>Leave Udaipur</td></tr>
<tr><td>12:00 noon</td><td>Temple visit, about an hour and a half</td></tr>
<tr><td>1:45 PM</td><td>Drive to Bera, 1.5 to 2 hours</td></tr>
<tr><td>4:00 to 7:00 PM</td><td>Evening safari</td></tr>
</tbody>
</table>
<p>This is tight. If you want a slow visit and a proper lunch, skip the evening safari and take the 6:00 AM drive the next day, or see Ranakpur on your way out of Jawai.</p>
<h2>What to wear and carry</h2>
<ul>
<li>Clothes that cover the shoulders and knees, for men and women.</li>
<li>Shoes that come off easily. The marble can be hot in summer, so carry socks.</li>
<li>Leave leather belts, wallets and bags in the car; Jain temples generally do not allow leather inside.</li>
<li>Ask about the camera rules and ticket at the counter.</li>
</ul>
<h2>What you will see</h2>
<p>The temple is built in pale marble with a forest of carved pillars, and no two are said to be the same. Walk to the centre and look up at the carved ceilings, then sit for a few minutes: the light moves through the open halls as you watch. The setting, in a wooded valley of the Aravalli hills, is half the pleasure.</p>
HTML, 'faq' => ['What time does Ranakpur temple open for tourists? | Visitors who are not worshipping are usually admitted from about 12 noon to 5 PM. Mornings are for prayer. Check before you go, as hours can change.', 'How long is the drive from Ranakpur to Jawai? | About 48 km, usually one and a half to two hours on hill and country roads.']],

            'kumbhalgarh-to-jawai' => ['body' => <<<'HTML'
<h2>Opening hours and the evening show</h2>
<p>The fort is usually open every day from <strong>9:00 AM to 6:00 PM</strong>. There is also a sound and light show after dark, normally around 6:45 PM. If you want to see the show, sleep near the fort that night and drive to Jawai the next day: the roads are winding and there is no safari left to catch.</p>
<h2>Three ways to fit in the fort</h2>
<table>
<thead><tr><th>Plan</th><th>How it runs</th><th>Our view</th></tr></thead>
<tbody>
<tr><td>Fort on the way to Jawai</td><td>At the gate for 9:00 AM, leave by 11:30 AM, evening safari at 4:00 PM</td><td>Works if you start very early from Udaipur or stay near the fort</td></tr>
<tr><td>Fort as a day out from Jawai</td><td>Morning safari, leave by 10:00 AM, back by evening</td><td>A long day; you miss one safari</td></tr>
<tr><td>A night at Kumbhalgarh</td><td>Fort and show, then Jawai next day by lunch</td><td>The most relaxed</td></tr>
</tbody>
</table>
<p>The drive between the fort and Bera takes 2 to 2.5 hours, because much of it is on hill roads.</p>
<h2>At the fort</h2>
<ul>
<li>The walk from the gate to the palace at the top is steep and paved. Take it slowly.</li>
<li>Go up first while it is cool, then walk a section of the wall on the way down.</li>
<li>Carry water; there is little shade.</li>
<li>Guests who find steps hard can still enjoy the view from the lower gates and the wall.</li>
</ul>
<h2>Fort, temple and leopards in one trip</h2>
<p>With three nights you can see all three without rushing: one night at Kumbhalgarh, then Ranakpur around noon the next day, then two nights in Jawai for three safaris.</p>
HTML, 'faq' => ['What are the opening hours of Kumbhalgarh Fort? | Usually 9:00 AM to 6:00 PM every day, with a sound and light show after dark, normally around 6:45 PM. Check before you go.', 'How long is the drive from Kumbhalgarh to Jawai? | About 81 km, usually two to two and a half hours because of the hill roads.']],

            'udaipur-to-jawai-by-car' => ['body' => <<<'HTML'
<h2>The route in stages</h2>
<ol>
<li><strong>Leave the city.</strong> Udaipur's morning traffic is slow. Start before 8:30 AM or after 10:00 AM.</li>
<li><strong>Udaipur to Gogunda and Pindwara.</strong> A good highway through the hills, with trucks. Overtake with patience.</li>
<li><strong>Pindwara to Nana and Bera.</strong> Smaller roads, villages, speed breakers and cattle. This part always takes longer than it looks on the map.</li>
</ol>
<p>The other way is through <strong>Ranakpur and Sadri</strong>. It is prettier and slower, with sharp bends. Take it when you plan to stop at the temple, not to save time.</p>
<h2>Self-drive checklist</h2>
<ul>
<li>Fill the tank before you leave the highway.</li>
<li>Download the offline map for Pali district.</li>
<li>Keep some cash and a FASTag with enough balance for tolls.</li>
<li>Carry water and a torch.</li>
<li>Watch for goats, camels and unmarked speed breakers near villages.</li>
<li>Aim to be at your hotel an hour before sunset. In December that means by about 4:45 PM.</li>
</ul>
<h2>Do you need a 4x4?</h2>
<p>No. An ordinary car is fine for reaching Bera and the hotels. You will not drive your own car on safari: the tracks around the hills are for the open gypsies, with drivers and trackers who know them. Park at your hotel and tell us where you are staying, and we will agree the meeting point.</p>
<h2>Driving back</h2>
<p>After the morning safari and breakfast, most guests leave at about 10:30 AM and are in Udaipur by early afternoon. For a flight, plan to be at the airport two hours before departure, and remember the airport is on the far side of the city, about 130 km from Bera.</p>
HTML, 'faq' => ['Do I need a 4x4 to drive to Jawai? | No. An ordinary car reaches Bera and the hotels. Safaris are in our open 4x4 gypsy, not in your own car.', 'Can I take my own car on the leopard safari? | No. Safaris run in open 4x4 gypsies with a driver and local tracker who know the tracks.']],

            'jawai-safari-price' => ['body' => <<<'HTML'
<h2>What is not included</h2>
<p>So there are no surprises, these are separate from the safari price:</p>
<ul>
<li>Your hotel and meals</li>
<li>The cab from Udaipur, Jodhpur or the railway station</li>
<li>Tips, which are up to you</li>
<li>Extra time for a longer private or photography drive, which we price in advance</li>
</ul>
<h2>What changes the price</h2>
<table>
<thead><tr><th>It depends on</th><th>Why</th></tr></thead>
<tbody>
<tr><td>Date</td><td>Christmas, New Year, Diwali and long weekends are in high demand</td></tr>
<tr><td>Type of drive</td><td>A half or full day, or a photography drive, keeps the jeep and tracker for longer</td></tr>
<tr><td>Number of jeeps</td><td>One jeep seats up to six guests. Seven or more need a second one</td></tr>
</tbody>
</table>
<p>The number of guests in the jeep does not change the price. One guest or six, the jeep costs the same.</p>
<h2>How to compare two quotes</h2>
<p>Prices in Jawai vary, and the cheapest message on WhatsApp is not always the same product. Ask each operator these five questions:</p>
<ol>
<li>Is the price for the <strong>whole jeep</strong> or for one seat?</li>
<li>How long is the drive, from start to finish?</li>
<li>Is a <strong>tracker</strong> with us, or only a driver?</li>
<li>Is anything added later?</li>
<li>What happens if it rains or we must change the date?</li>
</ol>
<p>Be careful with anyone who promises a leopard. No one controls a wild animal, and a guarantee tells you more about the seller than about the safari.</p>
<h2>Get the exact price for your date</h2>
<p>Send your date, number of guests and hotel with the short form below or on WhatsApp. We reply personally, usually within 12 hours, with the full price in writing. Nothing is charged until you confirm.</p>
HTML, 'faq' => ['Does the price change with the number of guests? | No. You pay for the jeep, so it is the same for one guest or six. A group of seven or more needs a second jeep.', 'Is the hotel included in the Jawai safari price? | No. We run safaris only. Your stay, meals and transfers are booked separately.']],

            'jawai-safari-timings' => ['body' => <<<HTML
<h2>Sunrise and sunset in Jawai, month by month</h2>
<p>Start times follow the light, which changes by more than an hour and a half over the year. These are the approximate times for Bera in the middle of each month:</p>
$sun
<p>In December and January the sun rises after 7:00 AM, so the first part of a morning safari is in the half-light before dawn, and the drive may start a little later. In May and June it is bright well before 6:00 AM. We confirm your exact start time when you book.</p>
<h2>What happens in the three hours</h2>
<ul>
<li><strong>First half hour:</strong> meet at the agreed point, settle in and drive to the hills. The tracker looks for fresh signs.</li>
<li><strong>The search:</strong> slow driving, stops to scan the rocks, and listening for alarm calls.</li>
<li><strong>A sighting:</strong> engine off, and we stay as long as the animal is relaxed.</li>
<li><strong>The last stretch:</strong> a viewpoint, the dam or village tracks on the way back, depending on the drive.</li>
</ul>
<h2>Be ready ten minutes early</h2>
<p>The best light and the most active time are at the start of the morning drive and the end of the evening one. Ten minutes lost at 6:00 AM cannot be made up later. Lay out your clothes, water and camera the night before, and ask your hotel for early tea.</p>
<h2>Why not go at midday?</h2>
<p>In the middle of the day leopards rest in caves and shade, the light is hard and the open jeep is hot for most of the year. Use those hours for breakfast, a hill temple, the dam or sleep. If you have a special wish for a longer day, ask about the <a href="/safaris/private-safari/">private expedition</a>.</p>
HTML, 'faq' => ['What time is sunrise in Jawai? | From about 5:45 AM in June to about 7:20 AM in January. Morning safaris follow the light, so the start can shift a little.', 'Is there a night safari in Jawai? | We do not run night safaris or use spotlights. Drives are in the morning and the evening.']],

            'morning-vs-evening-jawai-safari' => ['body' => <<<'HTML'
<h2>How the light and the leopards change</h2>
<p>On a <strong>morning</strong> drive you start in the cool half-light. A leopard that has been moving all night may still be walking or sitting out before it goes back to its cave. As the sun gets higher, the search gets harder, so the first hour matters most.</p>
<p>In the <strong>evening</strong> it works the other way round. The rocks are warm and quiet at 4:00 PM. Then the shadows grow, and leopards come out to sit on the ledges and look over the fields. The last hour is often the best one, so patience pays.</p>
<h2>By season</h2>
<table>
<thead><tr><th>Season</th><th>Morning</th><th>Evening</th></tr></thead>
<tbody>
<tr><td>November to February</td><td>Very cold in the open jeep; leopards sun themselves on the rock after sunrise</td><td>Pleasant; the sun sets by about 6:00 PM, so it gets cold at the end</td></tr>
<tr><td>March and October</td><td>Fresh and comfortable</td><td>Warm and comfortable</td></tr>
<tr><td>April to June</td><td>The better choice: it is cooler</td><td>Hot at the start; carry plenty of water</td></tr>
<tr><td>July to September</td><td>Green hills, clouds, possible rain</td><td>Dramatic skies, possible rain</td></tr>
</tbody>
</table>
<h2>If you have only one drive</h2>
<ul>
<li><strong>Arriving today, leaving tomorrow after breakfast?</strong> You can do both, so do both.</li>
<li><strong>With small children?</strong> Evening in winter, morning in summer.</li>
<li><strong>Older guests who feel the cold?</strong> Evening from November to February.</li>
<li><strong>Photographers?</strong> Evening for warm light on the rock; morning for soft light and a chance of mist.</li>
</ul>
<h2>The best pair of drives</h2>
<p>If you book two, take an <strong>evening followed by the next morning</strong>. The tracker finishes the evening knowing where the leopards were, and starts the morning in the right place. That is a real advantage over two separate days.</p>
HTML, 'faq' => ['Which is better in summer, morning or evening? | Morning, because it is cooler. The evening drive starts in the heat from April to June.', 'If I book two safaris, which two should they be? | An evening and the next morning. The tracker already knows where the leopards were the evening before.']],

            'how-many-days-in-jawai' => ['body' => <<<'HTML'
<h2>What each length of stay really gives you</h2>
<h3>One night, two safaris</h3>
<p>Arrive by early afternoon, take the evening drive, sleep near Bera, take the morning drive and leave after breakfast. It is short but complete: you see the hills in both lights. The risk is that one quiet drive is half of your trip.</p>
<h3>Two nights, three or four safaris</h3>
<p>This is what we suggest to most guests. You get a full day in the middle for the dam, a hill temple or simply rest, and one quiet drive does not matter. Families and first-time visitors find this the easiest pace.</p>
<h3>Three nights or more</h3>
<p>For photographers, birders and anyone who loves being outdoors. You can give one morning to the <a href="/safaris/dam-birding-safari/">birds at the dam</a>, take a day trip to <a href="/ranakpur-to-jawai/">Ranakpur</a>, and still do four leopard drives.</p>
<h2>How to decide</h2>
<table>
<thead><tr><th>You are</th><th>Stay</th></tr></thead>
<tbody>
<tr><td>Passing between Udaipur and Jodhpur</td><td>One night at least, two if you can</td></tr>
<tr><td>On a weekend from Ahmedabad</td><td>One or two nights</td></tr>
<tr><td>Flying in from Mumbai, Delhi or Bengaluru</td><td>Two nights</td></tr>
<tr><td>Travelling with young children</td><td>Two nights, with a free afternoon</td></tr>
<tr><td>A photographer or serious birder</td><td>Three nights</td></tr>
</tbody>
</table>
<h2>Do not plan too many drives</h2>
<p>Every safari means an early start or a late dinner. Six drives in three days sounds good on paper, but most people are tired by the fourth. Leave at least one half-day empty. If the drives go well, you can enjoy the view; if not, ask us to add a safari, subject to a free jeep.</p>
HTML, 'faq' => ['How many safaris should I book? | Two at least, and three or four if you stay two nights. More drives give you more chances, though a sighting is never guaranteed.', 'Is one night in Jawai worth it? | Yes, if you take both an evening and a morning safari. Two nights is more relaxed.']],

            'best-month-for-jawai-leopard-safari' => ['body' => <<<'HTML'
<h2>Choose by what matters to you</h2>
<table>
<thead><tr><th>You want</th><th>Come in</th><th>Why</th></tr></thead>
<tbody>
<tr><td>Leopards sunning on open rock</td><td>December, January</td><td>After a cold night they come out for the morning sun</td></tr>
<tr><td>Winter birds at the dam as well</td><td>Late November to mid-February</td><td>Cranes, geese and flamingos are here</td></tr>
<tr><td>Fewer visitors and mild weather</td><td>October, late January, February, March</td><td>Outside the holiday weeks</td></tr>
<tr><td>Green hills and clouds</td><td>August, September</td><td>The rain changes the whole landscape</td></tr>
<tr><td>A trip with small children</td><td>November, February, March</td><td>Neither very cold nor very hot</td></tr>
<tr><td>The quietest roads</td><td>April to June</td><td>Few people travel in the heat</td></tr>
</tbody>
</table>
<h2>The weeks to book early or avoid</h2>
<ul>
<li><strong>Diwali week</strong>, when many Gujarat families travel.</li>
<li><strong>20 December to 5 January</strong>, the busiest two weeks of the year.</li>
<li><strong>Long weekends</strong> around Republic Day (26 January) and Holi.</li>
</ul>
<p>In these weeks, book one to two weeks ahead or more. A weekday trip just before or after gives you the same weather with fewer jeeps.</p>
<h2>What about the hot months?</h2>
<p>From April to June the afternoon is often above 40°C. People still come, and mornings can be rewarding: the bushes are thin and animals stay near water. Take the morning drive, rest indoors until late afternoon and drink more water than you think you need. We would not suggest these months for very young children or for guests who struggle in the heat.</p>
<h2>Does the month change your chances?</h2>
<p>Less than people think. Jawai's leopards live here all year; they do not migrate. The season changes how comfortable you are and how long they stay in the open. The number of drives you take matters more than the month. See <a href="/jawai-leopard-sighting-chances/">sighting chances in Jawai</a>.</p>
HTML, 'faq' => ['Do leopards leave Jawai in summer? | No. They live in the hills all year. In summer they spend more of the day in caves and shade.', 'When is Jawai least crowded? | April to September is the quietest. In the main season, choose weekdays in October, February or March.']],

            'where-to-stay-near-jawai' => ['body' => <<<'HTML'
<h2>First check: how far is it from Bera?</h2>
<p>Many hotels use "Jawai" in their name, and some are a long way from the leopard hills. Before you pay, ask for the exact map location and look at the drive to <strong>Bera</strong>. Anything within about 20 minutes makes a 6:00 AM start easy. An hour away means a 4:30 AM alarm.</p>
<h2>Kinds of stay</h2>
<table>
<thead><tr><th>Type</th><th>What to expect</th><th>Good for</th></tr></thead>
<tbody>
<tr><td>Tented camps and lodges</td><td>Comfortable, scenic and the most expensive</td><td>Couples and special occasions</td></tr>
<tr><td>Small resorts and farm stays</td><td>Simple rooms, home-style food, open space</td><td>Families and groups</td></tr>
<tr><td>Hotels in Sumerpur or Falna</td><td>Basic town rooms near the railway</td><td>Late trains and tight budgets</td></tr>
</tbody>
</table>
<h2>Seven questions to ask the hotel</h2>
<ol>
<li>How many minutes is it to Bera by car?</li>
<li>Can you give us tea before 6:00 AM and breakfast after 9:00 AM?</li>
<li>Can you send a car to the station or airport, and at what price?</li>
<li>Is there hot water early in the morning in winter?</li>
<li>Is there a fence or a guard, and what are the rules for walking after dark?</li>
<li>Is the food vegetarian only, and can you cook for children?</li>
<li><strong>Is a safari part of the package, or can we book our own?</strong></li>
</ol>
<p>The last one matters. Some hotels include their own safari in the room price. If you want to come out with us, ask for a room-only or room-with-meals rate.</p>
<h2>After dark</h2>
<p>This is leopard country without fences. Do not walk outside the hotel grounds at night, keep children close, and use a torch on paths. Follow what the staff tell you: they live here.</p>
<p>We do not own or recommend a particular hotel and earn nothing from your choice. Tell us where you are staying and we will agree the meeting point.</p>
HTML, 'faq' => ['How close to Bera should I stay? | Within about 20 minutes by car is ideal, so the 6:00 AM safari does not need a very early alarm.', 'Can I book the hotel and the safari separately? | Yes. Ask the hotel for a rate without a safari, then book your jeep with us.']],

            'jawai-leopard-sighting-chances' => ['body' => <<<'HTML'
<h2>Why we do not give a percentage</h2>
<p>You will see claims of 90 or even 99 percent. Ask how they were counted. There is no official record of sightings in Jawai, so such a number is advertising. It also hides the question that matters: was it a leopard on a rock 40 metres away, or a shape on a far ridge through binoculars? Both count as a sighting on a website.</p>
<h2>What a sighting is usually like</h2>
<ul>
<li>Most leopards are first seen <strong>at a distance</strong>, on a ledge or at the mouth of a cave.</li>
<li>Often the animal is resting. It may lie still for half an hour, then stretch and walk.</li>
<li>Sometimes you get a few seconds as it crosses a gap in the rocks.</li>
<li>Now and then a leopard walks near the track. It is a gift, not a plan.</li>
</ul>
<p>Binoculars change the experience more than anything else you can bring.</p>
<h2>How the tracker finds them</h2>
<p>Trackers know which hills have been used in the past few days. They look for pugmarks on sandy tracks, check favourite ledges and listen for the alarm calls of langurs and peafowl. That knowledge is built day after day, which is why a local tracker matters more than a fast jeep. Read about <a href="/reading-alarm-calls-on-safari/">alarm calls</a>.</p>
<h2>What you can do</h2>
<ol>
<li>Book an <strong>evening and the next morning</strong>, so the tracker can carry on from the night before.</li>
<li>Wear dull colours and keep your voice low.</li>
<li>Stay until the end. The last twenty minutes of an evening are often the best.</li>
<li>Tell the tracker what you saw, even if you are not sure. Extra eyes help.</li>
</ol>
<h2>If you do not see one</h2>
<p>It happens, on good days and with good trackers. We would rather tell you this now than after the drive. You will still have been out among granite hills at sunrise, with peafowl, langurs, nilgai and herders on the move. If you can, take one more drive.</p>
HTML, 'faq' => ['How close do you get to leopards in Jawai? | It varies. Many are seen at a distance on the rocks, so bring binoculars. We keep a respectful distance and never crowd an animal.', 'What percentage of safaris see a leopard? | There is no official record, so we do not quote a number. Chances are good over two or more drives, but no one can promise a sighting.']],

            'private-vs-shared-jawai-safari' => ['body' => <<<'HTML'
<h2>How it feels on the day</h2>
<p>Picture a leopard asleep on a ledge. In a <strong>private jeep</strong> you decide: wait forty minutes for it to wake, or move on and look for another. In a <strong>shared jeep</strong> six strangers decide, and someone is always cold, bored or late for a train. Neither is wrong, but they are different mornings.</p>
<h2>The cost, worked out</h2>
<p>A private jeep starts from {price}, whoever is in it. Divide it by your group:</p>
<ul>
<li><strong>Six guests:</strong> about {price_each} each.</li>
<li><strong>Four guests:</strong> a quarter of the price each.</li>
<li><strong>Two guests:</strong> half each, with the whole jeep to yourselves.</li>
</ul>
<p>The more seats you fill, the smaller the difference to a shared seat.</p>
<h2>Who should have their own jeep</h2>
<ul>
<li><strong>Families:</strong> nobody minds if a child needs a break, a snack or an early finish.</li>
<li><strong>Photographers:</strong> you choose the angle and can stay for the light.</li>
<li><strong>Older guests:</strong> slower driving and more stops.</li>
<li><strong>Couples:</strong> quiet, and space for both of you to have a good view.</li>
</ul>
<h2>If someone offers you a shared seat</h2>
<p>Ask how many guests will be in the jeep, whether everyone faces the front, how long the drive lasts and whether a tracker comes along. More than six guests in one gypsy is crowded, and the people in the middle see less.</p>
<h2>Seven or more guests?</h2>
<p>You will need two jeeps. Tell us the size of your group and we will plan them together. See <a href="/jawai-group-safari-booking/">group safari booking</a>.</p>
HTML, 'faq' => ['How many people sit in a private jeep? | Up to six guests, plus the driver and tracker. For seven or more we use two jeeps.', 'Is a private jeep worth it for two people? | If the budget allows, yes. You choose the pace and how long to stay at a sighting.']],

            'jawai-day-trip-from-udaipur' => ['body' => <<<'HTML'
<h2>Day trip or one night? The honest comparison</h2>
<table>
<thead><tr><th></th><th>Day trip</th><th>One night</th></tr></thead>
<tbody>
<tr><td>Safaris</td><td>One</td><td>Two: evening and morning</td></tr>
<tr><td>Driving</td><td>About 230 km in one day</td><td>115 km each day</td></tr>
<tr><td>Night driving</td><td>Yes, 2.5 hours on the way back</td><td>None</td></tr>
<tr><td>Back in Udaipur</td><td>About 10:00 PM</td><td>Early afternoon the next day</td></tr>
<tr><td>Extra cost</td><td>None</td><td>One hotel night and one more safari</td></tr>
</tbody>
</table>
<p>If you can move one night of your Udaipur hotel to Jawai, do it. You double your chances and lose almost nothing.</p>
<h2>If it has to be a day trip</h2>
<ul>
<li><strong>Hire a driver.</strong> Do not drive yourself back after a long day.</li>
<li>Agree that the car <strong>waits</strong> during the safari and that the price includes the return.</li>
<li>Eat before the safari. Dinner will be late, so carry snacks and water.</li>
<li>From November to February, take a warm jacket: the end of the drive is cold, and it is dark by about 6:15 PM.</li>
<li>Tell us it is a day trip. In winter the light goes early, and we can agree the best start and meeting point for you.</li>
</ul>
<h2>Why not the morning safari?</h2>
<p>To be in Bera for 6:00 AM you would leave Udaipur at about 3:00 AM and drive unlit roads. We advise against it.</p>
<h2>A better version: Udaipur to Jodhpur with a stop</h2>
<p>If Jodhpur is on your plan, stay in Jawai on the way instead of coming back. It is about 115 km from Udaipur and about 170 km from Jodhpur, so you replace one long drive with two short ones and see leopards in between. See <a href="/jodhpur-to-jawai/">Jodhpur to Jawai</a>.</p>
HTML, 'faq' => ['What does a day trip from Udaipur include? | One evening safari and about five hours of driving. You return to Udaipur at about 10:00 PM.', 'Can I do the morning safari as a day trip from Udaipur? | We advise against it. You would have to leave at about 3:00 AM on dark roads. Stay the night near Bera instead.']],

            'jawai-with-kids' => ['body' => <<<'HTML'
<h2>By age</h2>
<table>
<thead><tr><th>Age</th><th>What to know</th></tr></thead>
<tbody>
<tr><td>Under 3</td><td>Bumpy tracks, dust, cold or heat, and a long time sitting still. We suggest waiting, or taking turns: one parent on each drive</td></tr>
<tr><td>3 to 6</td><td>Possible with a shorter drive. Sit in the middle between adults</td></tr>
<tr><td>7 to 12</td><td>A wonderful age: old enough to be patient and to spot things before you do</td></tr>
<tr><td>Teenagers</td><td>Give them the camera or the binoculars and a job</td></tr>
</tbody>
</table>
<p>Every child is different and you know yours best. Tell us the ages and we will advise honestly.</p>
<h2>What to pack for children</h2>
<ul>
<li>In winter: one more layer than you think, plus a cap that covers the ears, gloves and a small blanket.</li>
<li>In warm months: sun hat, sunscreen and more water than usual.</li>
<li>A scarf or mask for dust, and medicine for motion sickness if your child needs it.</li>
<li>Quiet snacks without noisy wrappers.</li>
<li>Any medicines you use. The nearest larger shops are in Sumerpur, not in the villages.</li>
</ul>
<h2>Keep them busy: a spotting game</h2>
<p>Leopards take time, so give points for everything else: a peacock, a langur with a baby, a kingfisher, a camel, a herder with a red turban, a crocodile, an owl, a pugmark in the sand. The first to ten chooses dinner. Children who are looking stay quiet, and they find things the adults miss.</p>
<h2>Safety</h2>
<ul>
<li>Everyone stays seated in the jeep. No standing on seats, no arms or legs outside.</li>
<li>No one gets down except where the driver says so.</li>
<li>Around the hotel, children stay with an adult after sunset. The hills have no fences.</li>
<li>Keep children back from the edge of the dam, because of the crocodiles.</li>
</ul>
<p>If a child has had enough, tell the driver. The jeep is yours, so you can turn back early without spoiling anyone's morning.</p>
HTML, 'faq' => ['What is the right age for a leopard safari? | Seven and up is ideal. Children from three to six can enjoy a shorter drive. For under-threes the long, bumpy drive is hard.', 'Can we end the safari early if a child is tired? | Yes. The jeep is private to your family, so just tell the driver.']],

            'jawai-in-january-february' => ['body' => <<<'HTML'
<h2>January and February are not the same</h2>
<table>
<thead><tr><th></th><th>January</th><th>February</th></tr></thead>
<tbody>
<tr><td>Mornings</td><td>The coldest of the year, sometimes below 10°C</td><td>Cold, but easier by the end of the month</td></tr>
<tr><td>Sunrise and sunset</td><td>About 7:20 AM and 6:10 PM</td><td>About 7:10 AM and 6:30 PM</td></tr>
<tr><td>Birds at the dam</td><td>At their best</td><td>Good until about the middle of the month</td></tr>
<tr><td>Visitors</td><td>Busy to about 5 January and around 26 January</td><td>Calmer, except at weekends</td></tr>
</tbody>
</table>
<h2>Why the cold helps</h2>
<p>Granite loses its heat overnight. After a cold night, leopards like to sit in the first sun, and on a bare rock they are easy to see. So do not be put off by a late sunrise: the half hour after the sun reaches the hills is worth being cold for.</p>
<h2>Dress for a moving jeep</h2>
<p>At 10°C, the wind in an open jeep feels much colder. Wear:</p>
<ul>
<li>A thermal layer, a fleece or sweater, and a windproof jacket on top</li>
<li>A cap over the ears, a scarf or neck warmer, and gloves</li>
<li>Warm socks and closed shoes</li>
</ul>
<p>By 9:00 AM you will be taking layers off, so bring a bag for them. There is a full list in the <a href="/jawai-winter-packing-list/">winter packing list</a>.</p>
<h2>A two-night winter plan</h2>
<ol>
<li><strong>Day 1:</strong> arrive by 2:00 PM, evening safari.</li>
<li><strong>Day 2:</strong> morning leopard safari, breakfast in the sun, rest, evening safari.</li>
<li><strong>Day 3:</strong> the <a href="/safaris/dam-birding-safari/">dam birding drive</a> for cranes, geese and flamingos, then travel.</li>
</ol>
<h2>When to book</h2>
<p>For the first week of January and the Republic Day weekend, ask us two weeks ahead or more. For weekdays in February, a few days is often enough. If you come from Delhi in early January, allow for fog delays.</p>
HTML, 'faq' => ['Is January too cold for a Jawai safari? | No, if you dress in layers. The first hour is cold in an open jeep, and it warms up quickly after sunrise.', 'Which is better, January or February? | January for birds and leopards in the morning sun; February for milder weather and fewer visitors.']],

            'bera-rajasthan-leopard-village' => ['body' => <<<'HTML'
<h2>Bera, Jawai, Sena, Sumerpur: who is who</h2>
<p>The names confuse almost everyone who plans a trip. In short:</p>
<ul>
<li><strong>Jawai</strong> is the river, the dam and, by habit, the whole area.</li>
<li><strong>Bera</strong> is a village among the hills, and the best-known base for leopard safaris.</li>
<li><strong>Sena</strong> is another village near the leopard hills, a name you will see on maps and hotel websites.</li>
<li><strong>Jawai Bandh</strong> means the dam, and is also part of the name of the railway station.</li>
<li><strong>Sumerpur</strong> is the market town and the closest place for proper shopping.</li>
</ul>
<p>So "Bera safari" and "Jawai safari" are the same thing: the same hills and the same leopards.</p>
<h2>What a day in Bera is like</h2>
<p>It starts before sunrise, with jeeps going out and tea on the stove. By nine the herders are on the road with goats, sheep and camels, and the sun is already on the rocks. The middle of the day is slow. At four the jeeps leave again, and after sunset it is properly dark, with more stars than you see in the city.</p>
<p>This is a working village, not a resort town. People farm, keep animals and send their children to school. Guests who greet people, dress modestly and ask before taking photographs are made welcome.</p>
<h2>What Bera does not have</h2>
<ul>
<li>A railway station with long-distance trains. The closest one is Sumerpur Jawai Bandh, 18 km away.</li>
<li>An airport, a mall or nightlife.</li>
<li>Many taxis. Arrange your return car the day before.</li>
<li>A strong signal everywhere. Download maps and tickets.</li>
</ul>
<h2>Between the drives</h2>
<p>Visit a small hill temple, sit by the <a href="/jawai/jawai-dam/">Jawai Dam</a>, see <a href="/things-to-do-in-bera/">other things to do in Bera</a>, or do nothing at all. The last one is underrated after a 5:30 AM alarm.</p>
HTML, 'faq' => ['Is a Bera safari the same as a Jawai safari? | Yes. Bera is a village in the Jawai area, and both names are used for safaris in the same leopard hills.', 'What is the nearest town to Bera? | Sumerpur, near the railway station about 18 km away, has the closest larger market.']],

            'temples-near-jawai' => ['body' => <<<'HTML'
<h2>Temples and leopards on the same hill</h2>
<p>Many shrines here are built into the rock, close to caves that leopards use. Priests and villagers go up the steps every day, and stories of a leopard resting near a temple are common. People treat the animal as part of the place. It is one of the reasons Jawai is so unusual, and it is described in more detail in <a href="/jawai/culture/">Jawai culture</a>.</p>
<p>It also means you should use common sense:</p>
<ul>
<li>Visit in <strong>full daylight</strong>, from about 9:30 AM to 3:30 PM.</li>
<li>Stay on the steps and the main path. Do not look into caves or climb the rocks for a photograph.</li>
<li>Keep children beside you.</li>
<li>If staff or villagers say not to go up, do not go.</li>
</ul>
<h2>Which one should you visit?</h2>
<table>
<thead><tr><th>You have</th><th>Go to</th></tr></thead>
<tbody>
<tr><td>An hour between safaris</td><td>A hill temple near your hotel, such as <a href="/dev-giri-temple-jawai/">Dev Giri</a></td></tr>
<tr><td>Half a day</td><td>A hill temple and the Jawai Dam</td></tr>
<tr><td>A day on the way to Udaipur</td><td><a href="/ranakpur-to-jawai/">Ranakpur</a>, usually open to visitors from 12 noon to 5 PM</td></tr>
<tr><td>A night to spare</td><td>Mount Abu and the Dilwara temples</td></tr>
</tbody>
</table>
<h2>Small things that matter</h2>
<ul>
<li>Shoes off before the shrine, and a head covering if others wear one.</li>
<li>Ask before you photograph the deity, the priest or people at prayer.</li>
<li>A small offering in the box is welcome but not expected.</li>
<li>Take your bottles and wrappers back with you. Litter attracts dogs, and dogs attract leopards.</li>
<li>Steps can be uneven and hot. Carry water, and socks in summer.</li>
</ul>
<p>During Navratri and local fairs the temples are full of music and families. It is a lovely time to visit if you do not mind the crowd.</p>
HTML, 'faq' => ['Do leopards really live near the temples in Jawai? | Yes, some hill shrines are close to caves that leopards use. Visit in daylight, stay on the steps and follow local advice.', 'What is the best time to visit the hill temples? | In full daylight between the two safaris, from about 9:30 AM to 3:30 PM.']],

            'where-is-jawai' => ['body' => <<<'HTML'
<h2>Finding Jawai on a map</h2>
<p>Search for <strong>Bera, Rajasthan</strong> for the leopard hills or <strong>Jawai Dam</strong> for the lake. If you search only for "Jawai", some maps show the dam, others the railway station or a hotel. For your booking, the exact location of your hotel is what counts.</p>
<ul>
<li><strong>State:</strong> Rajasthan, in the north-west of India</li>
<li><strong>Part of the state:</strong> the south-west, close to the border with Sirohi district</li>
<li><strong>Landscape:</strong> dry plains with isolated granite hills, on the western side of the Aravalli range</li>
<li><strong>River:</strong> the Jawai, which flows into the Luni</li>
</ul>
<h2>Is Jawai near the desert?</h2>
<p>Not in the way people imagine. The sand dunes of Jaisalmer are far to the north-west. Jawai is rocky and dry, but there are wheat and mustard fields in winter, and after the monsoon the hills turn green. If you want both dunes and leopards, plan a longer loop: Jaisalmer, Jodhpur, Jawai, Udaipur.</p>
<h2>What Jawai is not</h2>
<ul>
<li><strong>Not a national park.</strong> There is no main gate or core zone. A small area is a conservation reserve, and the rest is hills, farms and villages. See <a href="/is-jawai-a-national-park/">is Jawai a national park?</a></li>
<li><strong>Not a town.</strong> There is no "Jawai city", so decide which village your hotel is near.</li>
<li><strong>Not a tiger reserve.</strong> The big cat here is the leopard. Tigers are in Ranthambore and Sariska.</li>
</ul>
<h2>Where to go next</h2>
<p>Most guests see Jawai between two other places. Udaipur to Jodhpur is the easiest pair, with Ranakpur and Kumbhalgarh on the Udaipur side. From Gujarat, people combine it with Mount Abu. The <a href="/jawai-road-trip-rajasthan/">Rajasthan road trip guide</a> has sample routes.</p>
HTML, 'faq' => ['What should I search on Google Maps for Jawai? | Search for Bera, Rajasthan, for the leopard hills, or Jawai Dam for the lake.', 'Is Jawai in the Thar desert? | No. It is dry, rocky country beside the Aravalli hills, with farmland and a large dam. The dunes near Jaisalmer are far to the north-west.']],

            'jawai-bandh-leopard-conservation-reserve' => ['body' => <<<'HTML'
<h2>What "conservation reserve" means</h2>
<p>Indian law has several kinds of protected area. In a <strong>national park</strong>, people do not live or graze animals inside. A <strong>conservation reserve</strong> is lighter: it protects land used by wildlife while the people around it carry on with their lives. That suits Jawai, where leopards, herders and temples have shared the same hills for generations.</p>
<h2>How it is different for a visitor</h2>
<table>
<thead><tr><th></th><th>A typical tiger reserve</th><th>Jawai</th></tr></thead>
<tbody>
<tr><td>Entry</td><td>Gates, zones and permits with quotas</td><td>No single main gate; drives use village tracks around the hills</td></tr>
<tr><td>Landscape</td><td>Forest</td><td>Open granite hills, scrub, farmland and a lake</td></tr>
<tr><td>People</td><td>Mostly outside</td><td>Villages, herders and shrines among the hills</td></tr>
<tr><td>Main animal</td><td>Tiger</td><td>Leopard</td></tr>
</tbody>
</table>
<p>Rules on access can change, and some hills or tracks may be closed at times. We follow the current local rules, and we tell you if they affect your drive.</p>
<h2>Small reserve, bigger home</h2>
<p>At about 19.8 square kilometres, the reserve is small. Leopards do not know where it ends. They use many hills around Bera that are outside it, and walk through fields at night. This is why the behaviour of every jeep, hotel and visitor counts, inside the line and outside it.</p>
<h2>How your visit can help</h2>
<ul>
<li>Choose an operator who keeps a distance and turns the engine off.</li>
<li>Do not ask the driver to go closer, off the track or in front of the animal.</li>
<li>Do not share the exact place of a den or of cubs on social media.</li>
<li>Buy local: tea, food and crafts from the villages. When leopards bring income, there is more reason to live with them.</li>
<li>Take all plastic home.</li>
</ul>
<p>Our own rules are in the <a href="/about/conservation-ethics/">conservation and ethics code</a>.</p>
HTML, 'faq' => ['Do I need a permit to visit Jawai? | There is no single main gate as at a tiger reserve. Local rules can change, and we tell you when we confirm your booking if anything is needed.', 'Do leopards stay inside the reserve? | No. The reserve is small, and leopards also use the hills and farmland around it.']],
        ];
    }

    /** Add the sections to pages that do not have them yet. $only limits it to newly created pages. */
    public static function apply(?array $only = null): int
    {
        $done = 0;
        foreach (self::rows() as $slug => $row) {
            if ($only !== null && !in_array($slug, $only, true)) {
                continue;
            }
            $page = DB::one('SELECT id, body, faq FROM pages WHERE slug = ?', [$slug]);
            preg_match('~<h2>.*?</h2>~', $row['body'], $first);
            if (!$page || str_contains((string) $page['body'], $first[0])) {
                continue;
            }
            DB::update('pages', [
                'body' => self::insert((string) $page['body'], $row['body']),
                'faq' => trim(trim((string) $page['faq']) . "\n" . implode("\n", $row['faq'])),
                'updated_at' => now(),
            ], 'id = ?', [$page['id']]);
            $done++;
        }
        foreach (self::FIXES as $slug => $pairs) {
            if ($only !== null && !in_array($slug, $only, true)) {
                continue;
            }
            foreach ($pairs as [$from, $to]) {
                foreach (['intro', 'body', 'faq'] as $col) {
                    DB::q("UPDATE pages SET $col = REPLACE($col, ?, ?) WHERE slug = ?", [$from, $to, $slug]);
                }
            }
        }
        foreach (self::META as $slug => $text) {
            if ($only === null || in_array($slug, $only, true)) {
                DB::q("UPDATE pages SET meta_description = ? WHERE slug = ? AND meta_description LIKE '%shared%'", [$text, $slug]);
            }
        }
        return $done;
    }

    /** Put the new sections before the closing "read more" paragraphs, never between a heading and its text. */
    private static function insert(string $body, string $add): string
    {
        $head = rtrim($body);
        $tail = '';
        while (preg_match('~^(.*)(<p>(?:(?!</p>).)*href="/(?:(?!</p>).)*</p>)$~s', $head, $m) && !preg_match('~</h[23]>\s*$~', $m[1])) {
            $head = rtrim($m[1]);
            $tail = $m[2] . "\n" . $tail;
        }
        return trim($head . "\n" . trim($add) . "\n" . $tail);
    }
}
