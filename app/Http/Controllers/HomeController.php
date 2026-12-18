<?php

namespace App\Http\Controllers;

use App\Data;
use App\Models\Download;
use App\Models\DownloadType;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\GalleryType;
use App\Models\OfficeMail;
use App\Models\Page;
use App\Models\Popup;
use App\Models\Team;
use App\Models\TeamType;
use Carbon\Carbon;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


class HomeController extends Controller
{
    //
    public function index()
    {
        $setting=getSetting('homepage') ?? ((object)([
            'program' => '',
            'why' => '',
            'event' => '',
            'news' => '',
            'about' => [],
            'about_title' => [],

        ]));;
        $abouts=!empty($setting->about)
            ? Page::whereIn('id',(array) $setting->about)->select('id','title','short_desc','image')->get()
            : collect();

        $news=Page::where('type','news')->take(3)->latest()->get(['id','title','short_desc','created_at','image']);
        $facilities=Page::where('type','fac')->take(6)->latest()->get(['id','title','short_desc','image']);
        $galleryImages=Gallery::latest()->take(6)->get(['id','file','title']);
        $stats=[
            ['icon'=>'fa-building','count'=>Page::where('type','fac')->count(),'label'=>'Facilities'],
            ['icon'=>'fa-users','count'=>\App\Models\Student::count(),'label'=>'Our Students'],
            ['icon'=>'fa-chalkboard-teacher','count'=>Team::count(),'label'=>'Expert Teachers'],
            ['icon'=>'fa-trophy','count'=>Page::where('type','ach')->count(),'label'=>'Achievements'],
        ];
        $achievements=Page::where('type','ach')->take(4)->latest()->get(['id','title','short_desc','image']);
        $alumni=Page::where('type','alumni')->take(4)->latest()->get(['id','title','short_desc','image','desc']);
        $principal=Page::where('type','msg')->latest()->first();
        $teachers=Team::latest()->take(4)->get(['id','name','designation','image']);
        $notices=Page::where('type','not')->with('files')->take(4)->latest()->get();
        $events=Event::select(['id','title','short_desc','addr','start','end','start_time','end_time','image'])
            ->whereDate('start','>=',now()->toDateString())->orderBy('start')->take(3)->get();
        $popup=Popup::where('active',1)->first();

        return view('theme2.pages.home',compact('popup','setting','abouts','facilities','events','news','achievements','teachers','principal','notices','alumni','galleryImages','stats'));
    }

    public function migrate(Request $request){
        if($request->wAh9zNr=="testing_ground"){
            Artisan::call('migrate');
        }
    }

    public function image(){

    }

    public function pageType($type)
    {
        abort_unless(array_key_exists($type, Data::pageTypes), 404);
        $data=Page::where('type',$type)->latest()->get();
        $pageType=Data::pageTypes[$type];
        // return view('theme2.pages.multiple.'.$type,compact('data','pageType'));

        if(in_array($type,['not','career'])){
            return view('theme2.pages.multiple.not',compact('data','pageType'));
        }
        if($type=='alumni'){
            $data=$this->alumniQuery(request('batch'))->paginate(12);
            $batches=Page::where('type','alumni')->get(['desc'])
                ->map(fn($p)=>json_decode($p->desc ?? '')->alu_1 ?? null)
                ->filter()->unique()->values();
            return view('theme2.pages.multiple.alumni',compact('data','pageType','batches'));
        }
       else{
            return view('theme2.pages.multiple.common',compact('data','pageType'));

        }
    }


    // Alumni listing query, optionally filtered by batch (alu_1 in desc JSON).
    private function alumniQuery($batch = null)
    {
        $q = Page::where('type', 'alumni')->latest();
        if ($batch) {
            $ids = Page::where('type', 'alumni')->get(['id', 'desc'])
                ->filter(fn ($p) => (json_decode($p->desc ?? '')->alu_1 ?? null) === $batch)
                ->pluck('id');
            $q->whereIn('id', $ids);
        }
        return $q;
    }

    // Infinite-scroll fragment: returns the next page of alumni cards as HTML.
    public function alumniLoad(Request $request)
    {
        $data = $this->alumniQuery($request->query('batch'))
            ->paginate(12, ['*'], 'page', max(1, (int) $request->query('page', 1)));

        return response(view('theme2.pages.multiple._alumni_cards', compact('data'))->render())
            ->header('X-Has-More', $data->hasMorePages() ? '1' : '0');
    }

    public function page($id){
        $data=Page::findOrFail($id);
        // if($data->type=='fac'){
        //     return redirect()->route('page.type',['type'=>$data->type]);
        // }
        $type=Data::pageTypes[$data->type];
        $others=Page::where('type',$data->type)->where('id','<>',$id)->latest()->take(5)->get();
        $teamPreview=Team::latest()->take(4)->get(['id','name','designation','image']);
        // dd($others);
        // return view('theme2.pages.single.'.$data->type,compact('data','type','others'));
        if(in_array($data->type,['not','career'])){
            return view('theme2.pages.single.not',compact('data','type','others'));

        } if(in_array($data->type,['alumni'])){
            return view('theme2.pages.single.alumni',compact('data','type','others'));

        } if(in_array($data->type,['prog'])){
            return view('theme2.pages.single.prog',compact('data','type','others'));

        }else if(in_array($data->type,['msg'])){
            return view('theme2.pages.single.msg',compact('data','type','others'));

        }else{
            return view('theme2.pages.single.common',compact('data','type','others','teamPreview'));
        }
    }

    public function events(){
        $data=Event::paginate(10);
        return view('theme2.pages.multiple.event',compact('data'));

    }
    public function event($id){
        $data=Event::findOrFail($id);

        $others=Event::where('id','<>',$id)->latest()->take(5)->get();
        // dd($data);
        return view('theme2.pages.single.event',compact('data','others'));
    }

    public function gallery($id)
    {
        $type=GalleryType::findOrFail($id);
        $images=Gallery::where('gallery_type_id',$id)->get();
        return view('theme2.pages.single.gallery',compact('images','type'));

    }

    public function galleryType ()
    {
        $gallaries=GalleryType::all();
        return view('theme2.pages.multiple.gallery',compact('gallaries'));

    }

    public function team($id)
    {
        $type=TeamType::findOrFail($id);
        $members=Team::where('team_type_id',$id)->get();
        return view('theme2.pages.single.team',compact('members','type'));

    }

    public function teamSingle($id)
    {
        $member = Team::with('type')->findOrFail($id);
        return view('theme2.pages.single.team_member', compact('member'));
    }

    public function teamType ()
    {
        $types=TeamType::all();
        return view('theme2.pages.multiple.team',compact('types'));

    }

    public function downloads()
    {
        $types=DownloadType::where('parent_id',0)->with('childs')->get();
        $downloads=Download::select('title','file','download_type_id')->latest()->get();
        // dd($downloads);
        return view('theme2.pages.multiple.download',compact('downloads','types'));

    }

    public function contact(Request $request)
    {
        if ($request->isMethod('post')) {
            $silentSuccess = function () {
                return redirect()->back()->with('message', 'Thank you! Your message has been sent.');
            };

            // 1. Honeypot: real users never fill this.
            if ($request->filled('website_url')) {
                Log::warning('Contact form honeypot triggered', ['ip' => $request->ip()]);

                return $silentSuccess();
            }

            // 2. Signed time-trap: reject instant/expired submissions.
            $submittedAt = 0;
            try {
                $submittedAt = (int) Crypt::decryptString((string) $request->input('form_token'));
            } catch (DecryptException $e) {
                Log::warning('Contact form invalid token', ['ip' => $request->ip()]);

                return $silentSuccess();
            }

            $age = time() - $submittedAt;
            if ($submittedAt <= 0 || $age < 2 || $age > 21600) {
                Log::warning('Contact form time-trap triggered', ['ip' => $request->ip(), 'age' => $age]);

                return $silentSuccess();
            }

            // 3. Validation.
            $data = $request->validate([
                'name' => 'required|string|max:120',
                'email' => 'nullable|email|max:160',
                'subject' => 'required|string|max:200',
                'msg' => 'nullable|string|max:5000',
            ]);

            // 4. Optional Cloudflare Turnstile (only enforced when configured).
            if ($secret = config('services.turnstile.secret')) {
                $captchaOk = Http::asForm()
                    ->timeout(10)
                    ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                        'secret' => $secret,
                        'response' => (string) $request->input('cf-turnstile-response'),
                        'remoteip' => $request->ip(),
                    ])
                    ->json('success');

                if (!$captchaOk) {
                    Log::warning('Contact form captcha failed', ['ip' => $request->ip()]);

                    return redirect()->back()
                        ->withErrors(['captcha' => 'Captcha verification failed. Please try again.'])
                        ->withInput();
                }
            }

            // 5. Link-spam check (allow at most 2 links).
            $linkCount = preg_match_all('~https?://|www\.~i', (string) ($data['msg'] ?? ''));
            if ($linkCount > 2) {
                return redirect()->back()
                    ->withErrors(['msg' => 'Your message contains too many links.'])
                    ->withInput();
            }

            // 6. Per-email cooldown (10 minutes) to stop repeated submissions.
            if (!empty($data['email'])) {
                $cooldownKey = 'contact-form:' . sha1(strtolower($data['email']));
                if (!Cache::add($cooldownKey, true, 600)) {
                    return redirect()->back()
                        ->withErrors(['email' => 'Please wait a few minutes before sending another message.'])
                        ->withInput();
                }
            }

            // 7. Queue the message for the office mail sender.
            $contact = getSetting('contact');
            $to = !empty($contact->email) ? $contact->email : 'info@puse.edu.np';

            $body = '<h3>Website contact message</h3>'
                . '<p><strong>Name:</strong> ' . e($data['name']) . '</p>'
                . '<p><strong>Email:</strong> ' . e($data['email'] ?? '-') . '</p>'
                . '<p><strong>Subject:</strong> ' . e($data['subject']) . '</p>'
                . '<p><strong>Message:</strong><br>' . nl2br(e($data['msg'] ?? '')) . '</p>'
                . '<hr><p style="font-size:12px;color:#777">IP: ' . e($request->ip())
                . '<br>User agent: ' . e((string) $request->userAgent()) . '</p>';

            $mail = new OfficeMail();
            $mail->subject = 'Website contact: ' . $data['subject'];
            $mail->emails = json_encode([
                [
                    'emailAddress' => [
                        'name' => 'PUSOE Website',
                        'address' => $to,
                    ],
                ],
            ]);
            $mail->mail = $body;
            $mail->save();

            return $silentSuccess();
        }

        $data = getSetting('contact') ?? ((object)([
            'map' => '',
            'email' => '',
            'phone' => '',
            'addr' => '',
            'others' => [],

        ]));
        $faqs=Faq::all(['id','q']);
        $contactToken = Crypt::encryptString((string) time());

        return view('theme2.pages.single.contact', compact('data', 'faqs', 'contactToken'));

    }
    public function faq(Faq $faq)
    {

        return view('theme2.pages.single.faq',compact('faq'));
    }
}
