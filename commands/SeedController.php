<?php
namespace app\commands;

use app\components\Art;
use app\models\Ad;
use app\models\Application;
use app\models\Comment;
use app\models\DownloadLink;
use app\models\Genre;
use app\models\Message;
use app\models\Page;
use app\models\Port;
use app\models\RequestItem;
use app\models\Setting;
use app\models\Subscriber;
use app\models\User;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\FileHelper;

/**
 * Seeds the PortForge demo catalog (fictional titles + generated artwork).
 *
 *   php yii seed          (fresh install: migrate, then seed)
 *   php yii seed --fresh  (wipe catalog tables and re-seed)
 */
class SeedController extends Controller
{
    /** @var array<string,string> */
    private array $genreIds = [];

    /** @var string[] */
    private array $porters = [
        'NovaWorks', 'Kopi Interactive', 'PalmPort Studio', 'Dusk Team', 'Vector Forge',
        'Bintang Dev', 'Lumen Labs', 'Rimba Softworks', 'Harbor Pixel', 'Solaris Ports',
        'Mint Condition', 'Two Cats Studio',
    ];

    /** @var string[] */
    private array $developers = [
        'Northlight Games', 'Studio Kucing', 'Paper Kite', 'Blackreef', 'Tandem Works',
        'Rumah Pixel', 'Lowtide', 'Monsoon Labs', 'Basalt', 'Silver Fin',
    ];

    public function actionIndex(): int
    {
        $now = time();

        $this->truncateAll();
        $this->seedSettings();
        $this->seedPages();
        $this->seedGenres();
        $this->seedFiles();

        $ports = $this->portDataset();
        $commentPool = $this->commentPool();
        $names = ['Raka', 'Ayu', 'Dimas', 'Sari', 'Bima', 'Nadia', 'Fajar', 'Intan', 'Yoga', 'Maya', 'Kevin', 'Lia', 'Arif', 'Rina', 'Tono', 'Anonymous', 'Bagas', 'Citra'];

        $activeGenres = [];
        foreach (Genre::find()->all() as $g) {
            $activeGenres[$g->slug] = $g;
        }

        foreach ($ports as $i => $row) {
            [$title, $gSlug, $edition, $version, $size, $downloads, $ratingAvg, $votes, $createdAgo, $updatedAgo, $featured, $tags, $short] = $row;

            $genre    = $activeGenres[$gSlug] ?? null;
            $slug     = \app\components\Site::slugify($title);
            $porter   = $this->porters[$i % count($this->porters)];
            $developer = $this->developers[($i * 3 + 1) % count($this->developers)];
            $android  = ['Android 9+', 'Android 10+', 'Android 11+', 'Android 12+'][$i % 4];

            $created = date('Y-m-d H:i:s', $now - $createdAgo * 86400 - (($i * 7) % 20) * 3600);
            $updated = date('Y-m-d H:i:s', max(strtotime($created), $now - $updatedAgo * 86400 - (($i * 5) % 16) * 3600));

            $port = new Port();
            $port->title          = $title;
            $port->slug           = $slug;
            $port->genre_id       = $genre?->id;
            $port->edition        = $edition;
            $port->version        = $version;
            $port->size           = $size;
            $port->android_req    = $android;
            $port->porter         = $porter;
            $port->developer      = $developer;
            $port->short_desc     = $short;
            $port->description    = $this->description($title, $gSlug, $porter, $version, $edition, $android, $short, $i);
            $port->install_guide  = $this->installGuide($title, $slug, $gSlug);
            $port->requirements   = $this->requirements($android, $size);
            $port->changelog      = $this->changelog($version, $updated, $i);
            $port->tags           = $tags;
            $port->cover          = 'assets/covers/' . $slug . '.svg';
            $port->screenshots    = json_encode(['assets/screens/' . $slug . '-1.svg', 'assets/screens/' . $slug . '-2.svg', 'assets/screens/' . $slug . '-3.svg']);
            $port->video_url      = '';
            $port->status         = 'published';
            $port->featured       = $featured;
            $port->rating_sum     = (int) round($ratingAvg * $votes);
            $port->rating_count   = $votes;
            $port->views          = (int) round($downloads * (2.3 + ($i % 5) * 0.35));
            $port->downloads      = $downloads;
            $port->created_at     = $created;
            $port->updated_at     = $updated;
            $port->save(false);

            // Artwork ---------------------------------------------------------
            $genreArr = $genre ? $genre->toArray() : ['color' => '#5b3df5', 'color2' => '#ff6a3d', 'name' => 'Android Port'];
            $this->write('assets/covers/' . $slug . '.svg', Art::cover($port->toArray(), $genreArr));
            $screens = Art::screens($title, $genreArr['color'], $genreArr['color2'], $slug, 3);
            foreach ($screens as $n => $svg) {
                $this->write('assets/screens/' . $slug . '-' . ($n + 1) . '.svg', $svg);
            }

            // Download links ----------------------------------------------------
            $sizeNum = (float) $size;
            $big     = str_contains($size, 'GB') || $sizeNum >= 800;
            $order   = 0;
            $apkSize = $big ? (38 + ($i * 11) % 55) . ' MB' : $size;
            $this->addLink($port->id, 'Download APK', 'APK', 'files/portforge-demo-apk.zip', $apkSize, $version, $edition . ' build · arm64-v8a', $order++);
            if ($big) {
                $this->addLink($port->id, 'Download Game Data', 'DATA', 'files/portforge-demo-data.zip', $size, $version, 'Extract to /Android/obb/' . $slug . '/', $order++);
            }
            if ($i % 6 === 2) {
                $this->addLink($port->id, 'Download MOD APK', 'MOD', 'files/portforge-demo-mod.zip', $apkSize, $version, 'Unlocked extras · fan mod, use offline', $order++);
            }

            // Comments ------------------------------------------------------------
            $count = 2 + ($i % 4);
            for ($c = 0; $c < $count; $c++) {
                $entry = $commentPool[($i * 5 + $c * 3) % count($commentPool)];
                $cm = new Comment();
                $cm->port_id    = $port->id;
                $cm->name       = $names[($i * 3 + $c * 5) % count($names)];
                $cm->email      = '';
                $cm->type       = ['comment', 'comment', 'question', 'comment', 'review', 'comment'][($i + $c) % 6];
                $cm->body       = $entry;
                $cm->status     = 'approved';
                $cm->ip_hash    = '';
                $cm->created_at = date('Y-m-d H:i:s', $now - (($i * 13 + $c * 97 + 11) % 9000) * 60 - 300);
                $cm->save(false);
            }
        }

        $this->seedAds();
        $this->seedInbox($now);

        $this->stdout("Seeded " . count($ports) . " ports, " . Genre::find()->count() . " genres, " . Comment::find()->count() . " comments, " . Ad::find()->count() . " ads.\n");
        $this->stdout("Admin login: admin / admin123  →  /admin/login\n");
        return ExitCode::OK;
    }

    /* ------------------------------------------------------------------ helpers */

    private function truncateAll(): void
    {
        $db = Yii::$app->db;
        $db->createCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
        foreach (['download_tokens', 'port_ratings', 'comments', 'download_links', 'ports', 'genres', 'ads', 'pages', 'applications', 'requests', 'messages', 'subscribers', 'users', 'settings'] as $t) {
            $db->createCommand('TRUNCATE TABLE {{%' . $t . '}}')->execute();
        }
        $db->createCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
    }

    private function write(string $relPath, string $content): void
    {
        $full = Yii::getAlias('@webroot') . '/' . ltrim($relPath, '/');
        FileHelper::createDirectory(dirname($full));
        file_put_contents($full, $content);
    }

    private function addLink(int $portId, string $label, string $type, string $url, string $size, string $version, string $note, int $order): void
    {
        $l = new DownloadLink();
        $l->port_id   = $portId;
        $l->label     = $label;
        $l->type      = $type;
        $l->url       = $url;
        $l->size      = $size;
        $l->version   = $version;
        $l->note      = $note;
        $l->sort_order = $order;
        $l->clicks    = 0;
        $l->save(false);
    }

    private function seedSettings(): void
    {
        $defaults = [
            'site_name'           => 'PortForge',
            'site_tagline'        => 'PC & console games, forged for Android',
            'site_description'    => 'Discover Android ports of PC and console games. Browse releases and updates, compare requirements and download from a catalog refreshed every day.',
            'contact_email'       => 'hello@portforge.example',
            'telegram_url'        => 'https://t.me/',
            'ads_enabled'         => '1',
            'countdown_seconds'   => '10',
            'comments_moderation' => '1',
            'per_page'            => '12',
            'default_theme'       => 'light',
            'footer_note'         => 'PortForge is a community catalog of Android ports. Credits always stay with the original port creators — we do not claim ownership of their work.',
            'analytics_code'      => '',
            'revenue_share'       => '50',
        ];
        foreach ($defaults as $k => $v) {
            Setting::set($k, $v);
        }
        $user = new User();
        $user->username = 'admin';
        $user->name = 'Site Admin';
        $user->role = 'admin';
        $user->setPassword('admin123');
        $user->save(false);
    }

    private function seedGenres(): void
    {
        $genres = [
            ['Action', 'action', '#ff5a3c', '#7a1a12', 'swords'],
            ['Adventure', 'adventure', '#12a594', '#0a3f4a', 'compass'],
            ['Racing', 'racing', '#f59e0b', '#8a3a06', 'gauge'],
            ['Simulation', 'simulation', '#3b82f6', '#16296b', 'wrench'],
            ['Role Playing', 'role-playing', '#8b5cf6', '#35167a', 'book-open'],
            ['Strategy', 'strategy', '#22c55e', '#0f4a2b', 'chess-rook'],
            ['Sports', 'sports', '#ef4444', '#6b1414', 'trophy'],
            ['Arcade', 'arcade', '#ec4899', '#701a4e', 'joystick'],
            ['Casual', 'casual', '#eab308', '#6b3d08', 'coffee'],
            ['Puzzle', 'puzzle', '#06b6d4', '#12465a', 'puzzle'],
        ];
        foreach ($genres as $i => [$name, $slug, $c1, $c2, $icon]) {
            $g = new Genre();
            $g->name = $name;
            $g->slug = $slug;
            $g->color = $c1;
            $g->color2 = $c2;
            $g->icon = $icon;
            $g->sort_order = $i;
            $g->save(false);
            $this->genreIds[$slug] = (string) $g->id;
        }
    }

    private function seedFiles(): void
    {
        FileHelper::createDirectory(Yii::getAlias('@webroot') . '/files');
        foreach (['portforge-demo-apk.zip', 'portforge-demo-data.zip', 'portforge-demo-mod.zip'] as $name) {
            $path = Yii::getAlias('@webroot') . '/files/' . $name;
            $zip  = new \ZipArchive();
            if ($zip->open($path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
                $zip->addFromString('README.txt', "PortForge demo placeholder file ({$name}).\n\nThis archive is only here so the download flow works in the demo.\nReplace it with real files from the admin panel (Ports → Edit → Download links).\n");
                $zip->close();
            }
        }
    }

    /* ------------------------------------------------------------------ dataset */

    /**
     * @return array<int,array> [title, genre, edition, version, size, downloads, ratingAvg, votes, createdDaysAgo, updatedDaysAgo, featured, tags, short_desc]
     */
    private function portDataset(): array
    {
        return [
            ['Shadow Cove: Blackwater', 'action', 'Full', 'v1.2.0', '1.4 GB', 284000, 4.6, 1310, 12, 3, 0, 'Stealth, Offline, Story', 'Slip through a rain-soaked harbour city as a framed courier, using shadows, gadgets and quick takedowns to clear your name.'],
            ['Iron Vanguard', 'action', 'Beta', 'v0.9.5', '860 MB', 96400, 4.3, 640, 28, 6, 0, 'Mechs, Co-op, Controller', 'Pilot a modular mech through collapsing foundries in a co-op shooter built around heavy weapons and destructible cover.'],
            ['Crimson Ronin', 'action', 'Full', 'v1.0.4', '1.1 GB', 187500, 4.5, 980, 41, 14, 0, 'Hack and slash, Swordplay, Offline', 'Carve through lantern-lit castle towns as a wandering swordsman in a fast hack-and-slash with parry-focused combat.'],
            ['Echoes of Titan', 'action', 'Update', 'v2.1.0', '2.3 GB', 412000, 4.7, 2210, 66, 1, 1, 'Open world, Action RPG, Offline', 'Climb colossal ruins, tame storm beasts and uncover the mystery of a fallen civilisation in this sprawling action adventure.'],
            ['Last Bastion', 'action', 'Demo', 'v0.4.1', '540 MB', 31200, 4.0, 210, 9, 9, 0, 'Tower defense, Shooter, Demo', 'Hold a desert outpost against waves of scavengers with turrets, traps and a small set of hero abilities.'],
            ['Rooftop Reapers', 'action', 'Full', 'v1.1.2', '720 MB', 121300, 4.2, 560, 52, 20, 0, 'Parkour, Action, Offline', 'Chain wall-runs and zip-lines across a dense skyline while hunting corrupt executives in bite-sized missions.'],
            ['Ashen Blade', 'action', 'Full', 'v1.0.0', '980 MB', 76500, 4.4, 430, 18, 18, 0, 'Souls-like, Dark fantasy, Controller', 'A compact souls-like with deliberate stamina combat, hidden shortcuts and six towering bosses.'],
            ['Steel Horizon', 'action', 'Update', 'v1.3.0', '1.6 GB', 233400, 4.5, 1120, 37, 4, 0, 'Tank combat, Sci-fi, Online optional', 'Command prototype tanks across salt flats and orbital wrecks in a mission-driven vehicular combat game.'],
            ['Nightfall Protocol', 'action', 'Beta', 'v0.8.0', '1.2 GB', 58900, 4.1, 305, 22, 8, 0, 'Stealth, Hacking, Story', 'Break into corporate arcologies using drones, social engineering and a hacking mini-game that rewards patience.'],

            ['Hollow Lantern', 'adventure', 'Full', 'v1.1.0', '690 MB', 142000, 4.6, 720, 33, 10, 1, 'Puzzle adventure, Atmospheric, Offline', 'Guide a lantern-carrying child through a hand-drawn underground world where light reveals paths and hides dangers.'],
            ['Atlas of Dust', 'adventure', 'Beta', 'v0.6.2', '1.8 GB', 34200, 4.2, 180, 15, 5, 0, 'Exploration, Survival, Open world', 'Chart a wind-scoured desert continent, scavenge forgotten libraries and trade stories with wandering cartographers.'],
            ['The Last Lighthouse', 'adventure', 'Full', 'v1.0.0', '520 MB', 98400, 4.7, 540, 44, 44, 0, 'Story rich, Mystery, Offline', 'A slow-burning mystery told across one stormy night as you keep a lighthouse running and answer a radio signal that should not exist.'],
            ['Paper Moons', 'adventure', 'Full', 'v1.2.3', '1.3 GB', 167800, 4.4, 810, 58, 21, 0, 'Narrative, Point and click, Emotional', 'A fold-out storybook adventure about two siblings trying to hang a paper moon over their village before dawn.'],
            ['Whispering Pines', 'adventure', 'Demo', 'v0.3.0', '610 MB', 22300, 4.0, 150, 7, 7, 0, 'Horror, Walking sim, Demo', 'Investigate a silent forest ranger station where every radio log repeats the same voice — yours.'],
            ['Driftwood Diary', 'adventure', 'Full', 'v1.0.1', '470 MB', 45200, 4.3, 260, 26, 16, 0, 'Cozy, Crafting, Island', 'Wash ashore on a quiet island, craft tools from driftwood and write the diary of a castaway who decides to stay.'],
            ['Skybound Odyssey', 'adventure', 'Update', 'v1.4.0', '2.0 GB', 174600, 4.5, 900, 49, 2, 0, 'Airship, Exploration, Open world', 'Captain a patched-up airship across floating archipelagos, recruiting crew and mapping storm corridors.'],

            ['Neon Drift: Tokyo', 'racing', 'Full', 'v2.0.1', '1.5 GB', 356000, 4.8, 1720, 20, 2, 1, 'Drift, Arcade, Multiplayer', 'Slide through midnight expressway loops in a drift-racing love letter to Tokyo car culture, with deep tuning and ghost races.'],
            ['Apex Rally 86', 'racing', 'Full', 'v1.2.0', '1.2 GB', 208000, 4.5, 1100, 36, 12, 0, 'Rally, Off-road, Controller', 'Tackle gravel, tarmac and snow stages with a co-driver who actually reads the road ahead.'],
            ['Dust & Diesel', 'racing', 'Beta', 'v0.7.0', '940 MB', 64300, 4.2, 360, 25, 9, 0, 'Vehicular combat, Desert, Beta', 'Arm a battered pickup and outrun a dust storm while rival convoys try to strip it for parts.'],
            ['Turbo Kart Legends', 'racing', 'Update', 'v1.5.2', '680 MB', 189200, 4.4, 860, 61, 5, 0, 'Kart racer, Party, Split screen', 'A loud, colourful kart racer with 24 tracks, item chaos and local split-screen for up to four players.'],
            ['Coastal Rush', 'racing', 'Full', 'v1.0.0', '830 MB', 87300, 4.3, 420, 17, 17, 0, 'Arcade, Stunt, Time attack', 'Race along cliffside highways, link impossible stunts and beat community ghosts in quick-fire time attacks.'],
            ['Hyperlane Zero', 'racing', 'Demo', 'v0.5.0', '1.1 GB', 40100, 4.1, 230, 11, 11, 0, 'Anti-gravity, Futuristic, Demo', 'Pilot an anti-gravity racer through glass tunnels at three hundred kilometres per hour — one brake, zero regrets.'],

            ['Harbour Master 3D', 'simulation', 'Full', 'v1.0.3', '1.4 GB', 112000, 4.4, 520, 30, 13, 0, 'Logistics, Ships, Sandbox', 'Dock cargo ships, operate cranes and keep a busy container port moving without losing a single crate.'],
            ['Farmstead Chronicles', 'simulation', 'Update', 'v1.2.0', '760 MB', 153000, 4.6, 790, 47, 3, 0, 'Farming, Life sim, Cozy', 'Restore an overgrown family farm across four seasons with heirloom seeds, a stubborn tractor and good neighbours.'],
            ['Metro Mechanic', 'simulation', 'Beta', 'v0.9.0', '890 MB', 47800, 4.2, 270, 19, 7, 0, 'Repair, Subway, Management', 'Diagnose and repair subway trains overnight in a detailed mechanic sim where every bolt is where it should be.'],
            ['Pilot Life: Island Hopper', 'simulation', 'Full', 'v1.1.1', '1.7 GB', 92600, 4.3, 470, 39, 19, 0, 'Flight, Cargo, Islands', 'Fly bush planes between island airstrips, balancing weight, fuel and weather on short relaxing cargo runs.'],
            ['Tiny Town Architect', 'simulation', 'Full', 'v1.0.0', '560 MB', 68400, 4.4, 330, 23, 23, 0, 'City builder, Cozy, Creative', 'Sketch and raise a pocket-sized town block by block, then watch its tiny residents invent their own routines.'],

            ['Emberfall Chronicles', 'role-playing', 'Full', 'v1.3.0', '2.6 GB', 392000, 4.7, 1980, 55, 6, 1, 'JRPG, Turn-based, Epic', 'A forty-hour turn-based epic about a kingdom that survives by burning its memories, with a party that argues, grows and remembers.'],
            ['Runes of the Deep', 'role-playing', 'Beta', 'v0.8.4', '1.5 GB', 78400, 4.3, 410, 27, 8, 0, 'Dungeon crawler, Loot, Beta', 'Descend into flooded dwarven halls in a loot-driven dungeon crawler with rune crafting and permadeath modes.'],
            ['Starweaver Saga', 'role-playing', 'Update', 'v2.0.0', '2.1 GB', 165200, 4.5, 870, 68, 1, 1, 'Space RPG, Party, Story', 'Recruit misfit pilots, customise your ship and decide which star empire gets the ancient weave gate.'],
            ["King's Ledger", 'role-playing', 'Full', 'v1.1.0', '720 MB', 54200, 4.2, 290, 21, 14, 0, 'Tactical RPG, Choices, Medieval', 'Rule through receipts and reputation: every decree you sign in the royal ledger changes who shows up at your gates.'],
            ['Frostbound Tales', 'role-playing', 'Demo', 'v0.6.0', '1.2 GB', 29600, 4.1, 170, 13, 13, 0, 'Action RPG, Snow, Demo', 'A short, atmospheric action RPG set in a frozen village where the fire went out three winters ago.'],

            ['Ironclad Tactics', 'strategy', 'Full', 'v1.2.1', '940 MB', 131000, 4.5, 650, 34, 11, 0, 'Turn-based, Naval, Hex grid', 'Command ironclads and monitors in bite-sized hex battles where positioning and coal supply matter as much as cannons.'],
            ['Kingdom Rebuild', 'strategy', 'Update', 'v1.0.5', '480 MB', 98400, 4.3, 510, 42, 2, 0, 'City builder, Strategy, Medieval', 'Piece a shattered realm back together, balancing loyalty, taxes and harvests through a harsh winter.'],
            ['Orbit Command', 'strategy', 'Beta', 'v0.9.2', '610 MB', 51300, 4.2, 280, 16, 6, 0, 'Sci-fi RTS, Space, Beta', 'Mine asteroids, build shipyards and defend orbital lanes in a real-time strategy game designed for touch.'],
            ['Siege of Havenbrook', 'strategy', 'Full', 'v1.0.0', '780 MB', 73200, 4.4, 390, 24, 24, 0, 'Tower defense, Fantasy, Waves', 'Defend a storybook town from storybook monsters using walls, archers, oil and one very grumpy wizard.'],

            ['Street Hoops 3v3', 'sports', 'Full', 'v1.1.0', '870 MB', 146000, 4.5, 710, 29, 12, 0, 'Basketball, Arcade, Online', 'Fast half-court basketball with exaggerated dunks, street rules and quick online 3v3 matches.'],
            ['Top Spin Legends', 'sports', 'Beta', 'v0.7.3', '640 MB', 49800, 4.1, 250, 18, 9, 0, 'Tennis, Arcade, Beta', "Time your topspin and read your opponent's body language in a snappy arcade tennis sim with four Grand Slam-style tours."],
            ["Goalbound '98", 'sports', 'Full', 'v1.0.2', '720 MB', 118000, 4.6, 620, 38, 15, 0, 'Football, Retro, Local multiplayer', 'A retro football classic reborn with chunky pixels, wobbly keepers and blistering local multiplayer.'],
            ['Boardwalk Skate', 'sports', 'Update', 'v1.2.0', '530 MB', 66200, 4.3, 340, 50, 4, 0, 'Skateboarding, Combo, Chill', 'Grind, kickflip and chain combos along a seaside boardwalk while a lo-fi soundtrack keeps the tempo.'],

            ['Pixel Dungeon Dash', 'arcade', 'Full', 'v2.2.0', '410 MB', 173000, 4.5, 890, 46, 16, 0, 'Roguelike, Speedrun, Pixel', 'A frantic pixel roguelike where every run is three minutes long and the dungeon remembers your best shortcuts.'],
            ['Cosmic Pinball Deluxe', 'arcade', 'Full', 'v1.0.0', '380 MB', 61200, 4.4, 310, 14, 14, 0, 'Pinball, Physics, Tables', 'Six original sci-fi pinball tables with tuned physics, mission modes and a very chatty onboard computer.'],
            ['Beat Runner', 'arcade', 'Update', 'v1.4.1', '450 MB', 104300, 4.4, 520, 35, 7, 0, 'Rhythm, Endless runner, Music', 'Sprint, slide and wall-jump on the beat through a neon city that builds itself around your favourite tracks.'],

            ['Cozy Cafe Story', 'casual', 'Full', 'v1.2.0', '390 MB', 128000, 4.6, 640, 32, 10, 0, 'Cooking, Management, Cozy', 'Brew, bake and decorate a tiny corner cafe while getting to know every regular by their usual order.'],
            ['Bubble Bay', 'casual', 'Full', 'v1.0.0', '280 MB', 74200, 4.2, 350, 20, 20, 0, 'Match-3, Relaxing, Offline', 'Pop seashell bubbles across 240 handcrafted puzzle boards with gentle power-ups and no timers unless you want them.'],
            ['Retro Rewind Arcade', 'casual', 'Update', 'v1.1.0', '360 MB', 89300, 4.3, 430, 43, 5, 0, 'Mini games, Retro, Party', 'Twelve original arcade mini-games in one cabinet, from rope-jumping to a surprisingly deep brick breaker.'],

            ['Lumen: Light Puzzles', 'puzzle', 'Full', 'v1.0.0', '320 MB', 56700, 4.5, 290, 15, 15, 0, 'Light, Logic, Brain teaser', 'Bend, split and colour beams of light to wake sleeping murals across 130 handcrafted chambers.'],
            ['Sudoku Harbor', 'puzzle', 'Full', 'v1.3.0', '240 MB', 43500, 4.3, 220, 26, 18, 0, 'Sudoku, Daily puzzle, Offline', 'A calm harbour-themed Sudoku collection with daily boards, smart hints and five difficulty tiers.'],
            ['Wordwake', 'puzzle', 'Beta', 'v0.7.0', '260 MB', 39800, 4.2, 200, 10, 10, 0, 'Word game, Anagram, Beta', 'Drag letters to wake sleepy sea creatures in a relaxed anagram game with a new themed shoal every morning.'],
        ];
    }

    private function description(string $title, string $genreSlug, string $porter, string $version, string $edition, string $android, string $short, int $i): string
    {
        $blurbs = [
            'action'       => [
                'The port keeps the original pacing intact: short, punchy encounters, generous checkpoints and a control scheme rebuilt for touch screens. Combat animations are locked to 60 FPS on capable devices, with a battery-saver profile for longer sessions.',
                'Expect weighty movement, readable enemy tells and plenty of secrets tucked behind optional routes. The launcher lets you tweak resolution scale, shadow quality and vibration before the first mission starts.',
            ],
            'adventure'    => [
                'This is a quiet, explorative game best played with headphones. Autosave slots, adjustable text size and a hint system make it comfortable on a phone, while the art direction still shines on larger tablets.',
                'The Android build adds cloud-free local saves, an optional objective marker and a photo mode. Exploration is paced around short sittings, so you can dip in for ten minutes or lose an evening.',
            ],
            'racing'       => [
                'Steering is tuned for both tilt and touch, with analogue triggers for throttle and brake if you own a controller. The port includes every car and track from the final desktop update, plus a 60 FPS performance mode.',
                'Races are short and restart instantly, which makes this a perfect pick-up-and-play port. Graphics presets range from battery friendly to high fidelity with motion blur and reflections.',
            ],
            'simulation'   => [
                'Menus are reworked for smaller displays and every job can be completed with a single thumb. Sessions save automatically, so a delivery or a work shift can be paused at any moment without losing progress.',
                'The simulation depth is untouched: full economy, day and night cycles and detailed management screens. A simplified control mode is available for players who prefer a calmer ride.',
            ],
            'role-playing' => [
                'The full campaign is here, including side quests, crafting and new-game-plus. Combat menus are enlarged for touch, and controller prompts switch automatically when a gamepad is connected.',
                'Party management and inventory screens have been redesigned for portrait-friendly reading, and the port adds an auto-battle option for grinding sessions. Save data lives on the device and can be exported from the launcher menu.',
            ],
            'strategy'     => [
                'Touch gestures replace the mouse: tap to select, drag to pan, pin to issue orders. Matches are saved mid-turn, so longer campaigns fit neatly around a commute.',
                'Skirmish, campaign and difficulty settings are fully included. A compact UI mode hides unnecessary panels on smaller phones, while tablet users get the complete desktop-style layout.',
            ],
            'sports'       => [
                'Controls are responsive and remappable, with simple one-button and advanced skill moves separated so newcomers can enjoy a match immediately. Local multiplayer is supported through pass-and-play.',
                'The port adds a quick-match mode, adjustable quarter length and full controller support. Character models and stadiums are unchanged from the original release.',
            ],
            'arcade'       => [
                'Runs are short, restarting is instant and the whole game works offline. High scores are stored locally with ghost replays for your best attempts.',
                'The arcade flow is fully preserved, with crisp scaling for high refresh rate screens and optional scanline filters for that authentic cabinet look.',
            ],
            'casual'       => [
                'Designed for short breaks: auto-save after every level, no forced timers and optional gentle audio. Progress syncs through local backup files you can export from settings.',
                'The pacing is relaxed and the interface is built for one-handed play. Daily bonuses and offline progression work without any account.',
            ],
            'puzzle'       => [
                'Every puzzle is handcrafted and solvable without guessing. Undo is unlimited, hints explain the logic instead of just giving the answer, and progress saves automatically after each move.',
                'Levels are grouped into bite-sized chapters with optional timed and zen modes. Colour-blind palettes and a left-handed layout are included.',
            ],
        ];

        $pool = $blurbs[$genreSlug] ?? $blurbs['action'];
        $g    = ucfirst(str_replace('-', ' ', $genreSlug));

        return $short . "\n\n" . $pool[$i % 2]
            . "\n\nThis {$g} release is maintained by {$porter} and is currently at {$version} ({$edition} edition). It requires {$android} and runs entirely on-device. Read the installation guide below before your first launch — larger releases may need an extra data package placed in the right Android folder.";
    }

    private function installGuide(string $title, string $slug, string $genreSlug): string
    {
        $lines = [
            "Download the APK from the download section on this page and allow installs from unknown sources when Android asks.",
            "If a Game Data / OBB package is listed, download it too and extract the folder to /Android/obb/{$slug}/ (create the folder if it does not exist).",
            "Open {$title}, grant storage permission and let the launcher verify its files. On first launch the port may spend a few seconds compiling shaders.",
            "Pick touch controls or connect a Bluetooth gamepad from the in-game settings. Lower the resolution scale if the game feels heavy on your device.",
            "Restart the game if it closes during the first launch — most first-run issues are solved by freeing 1–2 GB of RAM and trying again.",
        ];
        if ($genreSlug === 'simulation' || $genreSlug === 'strategy') {
            $lines[3] = 'Choose between the compact touch layout and the full panel layout in Settings → Interface, or connect a Bluetooth mouse and keyboard.';
        }
        return implode("\n", $lines);
    }

    private function requirements(string $android, string $size): string
    {
        return implode("\n", [
            $android . ' (64-bit recommended)',
            'ARM64 device with Vulkan 1.1 or OpenGL ES 3.1',
            '4 GB RAM recommended (3 GB minimum)',
            $size . ' free storage',
            'Touch controls · Bluetooth gamepad supported',
            'No internet connection required after installation',
        ]);
    }

    private function changelog(string $version, string $updated, int $i): string
    {
        $notes = [
            'Improved stability on Mali and Adreno GPUs',
            'Added a 60 FPS toggle and fixed audio crackle',
            'Fixed touch controls overlapping the HUD on tall screens',
            'Reduced shader compilation stutter on first launch',
            'Added gamepad remapping and controller rumble support',
            'Fixed a crash when resuming the game from the background',
            'Tuned memory usage for devices with 4 GB RAM',
        ];
        $prev1 = $this->bumpVersion($version, -1);
        $prev2 = $this->bumpVersion($version, -2);

        return implode("\n", [
            $version . ' — ' . date('M j, Y', strtotime($updated)) . ' — ' . $notes[$i % count($notes)],
            $prev1 . ' — ' . date('M j, Y', strtotime($updated) - 16 * 86400) . ' — ' . $notes[($i + 3) % count($notes)],
            $prev2 . ' — ' . date('M j, Y', strtotime($updated) - 41 * 86400) . ' — Initial public port release',
        ]);
    }

    private function bumpVersion(string $version, int $delta): string
    {
        if (!preg_match('/^v?(\d+)\.(\d+)(?:\.(\d+))?/', $version, $m)) {
            return $version;
        }
        $parts = [(int) $m[1], (int) $m[2], (int) ($m[3] ?? 0)];
        $parts[2] = max(0, $parts[2] + $delta);
        return 'v' . $parts[0] . '.' . $parts[1] . '.' . $parts[2];
    }

    /** @return string[] */
    private function commentPool(): array
    {
        return [
            'Running smoothly on my Snapdragon 7 series, 45–60 FPS with medium settings. Great port!',
            'Does this work on a MediaTek Helio G85? Would love to try it before installing.',
            'Touch controls feel responsive, but the camera could use a sensitivity slider.',
            'Downloaded the data package and extracted it, booted on the first try. Thanks for the upload!',
            'Please update to the latest version — the new patch adds a photo mode.',
            'Works with my Xbox controller out of the box. Much better than touch for this one.',
            'The launcher keeps asking for storage permission on every launch on Android 14.',
            'Honestly impressed by how well this runs on a 2020 mid-ranger. Solid 8/10.',
            'Is the data file mandatory? The APK alone opens but hangs at the loading screen.',
            'Audio stutters for the first ten seconds, after that it is flawless.',
            'Requesting the sequel next, please!',
            'Graphics settings → medium, resolution 0.8x and it hits a stable 60 FPS on my phone.',
            'Installed on a Realme 9 Pro+, works fine. Remember to allow unknown apps first.',
            'Review: solid port overall, a minor UI scaling issue near the notch but very playable.',
            'Can you add a 120 Hz option? The display clearly supports it.',
            'My save file disappeared after the update — is there a way to back it up?',
            'Best port on the site this month, been playing all weekend.',
            'The gamepad mapping screen is missing for me on the beta build.',
            'Does anyone know which folder the save data goes to on Android 13?',
            'Followed the guide step by step and it worked. Extracting the data package was the key.',
            'FPS drops a little in the big city area, everything else is fine on a Dimensity 8100.',
            'Thanks, works on Android 13 (Poco F4).',
            'Is this the full game or a demo? The page says Full but I want to be sure.',
            'Controller rumble works and the touch layout auto-hides — nice touch.',
            'Took two tries to install, third launch has been perfect since.',
            'Battery drain is noticeable at high settings, medium is the sweet spot.',
        ];
    }

    /* ------------------------------------------------------------------ ads */

    private function seedAds(): void
    {
        $bannerDefs = [
            ['slot' => 'header', 'name' => 'Advertise on PortForge', 'kicker' => 'House ad', 'head' => 'Put your brand in front of 40K+ mobile gamers every month', 'cta' => 'Get media kit', 'c1' => '#5b3df5', 'c2' => '#9333ea', 'url' => 'contact', 'w' => 970, 'h' => 120],
            ['slot' => 'home_hero', 'name' => 'Creator partnership', 'kicker' => 'For port creators', 'head' => 'Publish your Android port and earn from every download page', 'cta' => 'Become a partner', 'c1' => '#0f766e', 'c2' => '#12b5a5', 'url' => 'authors', 'w' => 970, 'h' => 120],
            ['slot' => 'home_mid', 'name' => 'Controller guide', 'kicker' => 'Play better', 'head' => 'Controller setup guide — map any gamepad in five minutes', 'cta' => 'Read guide', 'c1' => '#b45309', 'c2' => '#f59e0b', 'url' => 'guide', 'w' => 970, 'h' => 120],
            ['slot' => 'in_feed', 'name' => 'Your ad could be here', 'kicker' => 'Sponsored slot', 'head' => 'Your ad could be here', 'cta' => 'Contact us', 'c1' => '#1e1b4b', 'c2' => '#4f46e5', 'url' => 'contact', 'w' => 640, 'h' => 300],
            ['slot' => 'catalog_sidebar', 'name' => 'Advertise here', 'kicker' => 'Sidebar 300×300', 'head' => 'Advertise here', 'cta' => 'Get rates', 'c1' => '#7f1d1d', 'c2' => '#ef4444', 'url' => 'contact', 'w' => 300, 'h' => 300],
            ['slot' => 'port_inline', 'name' => 'Earn 50% revenue share', 'kicker' => 'Partner program', 'head' => 'Port creators earn 50% of download page revenue', 'cta' => 'Learn more', 'c1' => '#14532d', 'c2' => '#22c55e', 'url' => 'authors', 'w' => 728, 'h' => 160],
            ['slot' => 'port_above_downloads', 'name' => 'Advertise on download pages', 'kicker' => 'High intent traffic', 'head' => 'Advertise on download pages — visible, labelled, measurable', 'cta' => 'Contact us', 'c1' => '#3b0764', 'c2' => '#9333ea', 'url' => 'contact', 'w' => 728, 'h' => 160],
            ['slot' => 'port_sidebar', 'name' => 'Submit your port', 'kicker' => 'Creators', 'head' => 'Submit your port', 'cta' => 'Apply now', 'c1' => '#083344', 'c2' => '#06b6d4', 'url' => 'authors', 'w' => 300, 'h' => 300],
            ['slot' => 'download_gate', 'name' => 'Publish your port', 'kicker' => 'Sponsored', 'head' => 'Your port here — free publishing plus revenue share', 'cta' => 'Start now', 'c1' => '#1e1b4b', 'c2' => '#5b3df5', 'url' => 'authors', 'w' => 728, 'h' => 160],
            ['slot' => 'download_gate_side', 'name' => 'Gamepad guide', 'kicker' => 'Tips', 'head' => 'Better controls', 'cta' => 'Read guide', 'c1' => '#713f12', 'c2' => '#eab308', 'url' => 'guide', 'w' => 300, 'h' => 300],
            ['slot' => 'footer', 'name' => 'Subscribe to releases', 'kicker' => 'Newsletter', 'head' => 'New ports and updates, straight to your inbox', 'cta' => 'Subscribe', 'c1' => '#1c1917', 'c2' => '#5b3df5', 'url' => 'home', 'w' => 970, 'h' => 120],
        ];

        $n = 0;
        foreach ($bannerDefs as $b) {
            $slug = 'ad-' . $b['slot'];
            $svg  = Art::banner($b['kicker'], $b['head'], $b['cta'], $b['c1'], $b['c2'], $b['w'], $b['h']);
            $this->write('assets/ads/' . $slug . '.svg', $svg);
            $ad = new Ad();
            $ad->name       = $b['name'];
            $ad->slot       = $b['slot'];
            $ad->format     = 'image';
            $ad->image      = 'assets/ads/' . $slug . '.svg';
            $ad->url        = $b['url'];
            $ad->active     = 1;
            $ad->impressions = 12000 + ($n * 1731) % 40000;
            $ad->clicks     = 180 + ($n * 137) % 720;
            $ad->created_at = date('Y-m-d H:i:s', time() - 20 * 86400);
            $ad->save(false);
            $n++;
        }

        $offers = [
            ['Partner program — earn 50% on every download page', 'Creators', 'Share revenue from your own port pages', '#0f766e', '#12b5a5', 'authors'],
            ['Advertise on PortForge', 'Sponsored', 'Leaderboards, sidebars and download-page placements', '#4338ca', '#7c3aed', 'contact'],
            ['Request an Android port', 'Community', 'Tell us which PC or console game to port next', '#9a3412', '#f97316', 'requests'],
            ['Controller setup guide', 'Play better', 'Map any Bluetooth gamepad in five minutes', '#334155', '#64748b', 'guide'],
        ];
        foreach ($offers as $i => [$name, $kicker, $head, $c1, $c2, $url]) {
            $slug = 'offer-' . ($i + 1);
            $this->write('assets/ads/' . $slug . '.svg', Art::offer($kicker, $head, $c1, $c2));
            $ad = new Ad();
            $ad->name   = $name;
            $ad->slot   = 'offers';
            $ad->format = 'image';
            $ad->image  = 'assets/ads/' . $slug . '.svg';
            $ad->url    = $url;
            $ad->active = 1;
            $ad->impressions = 8000 + $i * 2310;
            $ad->clicks = 120 + $i * 77;
            $ad->created_at = date('Y-m-d H:i:s', time() - 20 * 86400);
            $ad->save(false);
        }
    }

    /* ------------------------------------------------------------------ inbox + pages */

    private function seedInbox(int $now): void
    {
        $apps = [
            ['Andi Pratama', 'andi@example.com', 'Sonic-like racer "Turbo Shell"', 'https://example.com/turbo-shell', 'Hi! I ported a kart racer to Android with touch and gamepad support. I would love to publish updates here and join the revenue share program.'],
            ['Maria Santos', 'maria@example.com', 'Retro platformer collection', 'https://example.com/retro-pack', 'I maintain three retro platformers already available on Android. Looking for a place to host download pages in English.'],
            ['Local Studio ID', 'hello@localstudio.example', 'Puzzle game "Lumen"', '', 'We own the original game and made the Android version ourselves. Interested in the 50% revenue share terms.'],
        ];
        foreach ($apps as $i => $a) {
            $m = new Application();
            $m->name = $a[0]; $m->email = $a[1]; $m->project = $a[2]; $m->link = $a[3]; $m->message = $a[4];
            $m->status = $i === 0 ? 'new' : 'handled';
            $m->created_at = date('Y-m-d H:i:s', $now - ($i * 6 + 2) * 3600);
            $m->save(false);
        }

        $reqs = [
            ['Raka', '', 'Hades-style action roguelike', 'Would love to see a port of any isometric roguelike with controller support.', 'new'],
            ['Nadia', '', 'Open-world fishing game', 'Is there any chance for a relaxing 3D fishing port? Touch controls only is fine.', 'new'],
            ['Fajar', '', 'Old school city builder', 'The 90s style isometric city builders would be perfect on a tablet.', 'handled'],
            ['Yoga', '', 'Split-screen party games', 'More local multiplayer ports please, ideally with gamepad support.', 'new'],
        ];
        foreach ($reqs as $i => $r) {
            $m = new RequestItem();
            $m->name = $r[0]; $m->email = $r[1]; $m->title = $r[2]; $m->details = $r[3]; $m->status = $r[4];
            $m->created_at = date('Y-m-d H:i:s', $now - ($i * 9 + 1) * 3600);
            $m->save(false);
        }

        $msgs = [
            ['Kevin', 'kevin@example.com', 'Broken link on Apex Rally 86', 'The data mirror gives a "file not found" error on the download page. Everything else works great, thanks!'],
            ['Ayu', 'ayu@example.com', 'Advertising inquiry', 'We would like to book the download-gate banner for one month. Could you share rates and available slots?'],
        ];
        foreach ($msgs as $i => $c) {
            $m = new Message();
            $m->name = $c[0]; $m->email = $c[1]; $m->subject = $c[2]; $m->body = $c[3];
            $m->status = 'new';
            $m->created_at = date('Y-m-d H:i:s', $now - ($i * 14 + 3) * 3600);
            $m->save(false);
        }

        foreach (['raka@example.com', 'maya@example.com', 'bagas@example.com'] as $i => $email) {
            $s = new Subscriber();
            $s->email = $email;
            $s->created_at = date('Y-m-d H:i:s', $now - ($i + 1) * 86400);
            try {
                $s->save(false);
            } catch (\Throwable $e) {
                // duplicate is fine
            }
        }
    }

    private function seedPages(): void
    {
        $share = '50';
        $pages = [
            'about' => ['About PortForge', <<<HTML
<h2>One catalog for Android ports</h2>
<p>PortForge is a community-driven catalog that helps players discover PC and console games adapted for Android phones and tablets. We do not develop every port listed here — we bring together releases from different creators so it is easier to compare versions, check requirements and read installation notes before downloading.</p>
<h2>What you will find on every page</h2>
<ul>
<li>Version, edition and last update date</li>
<li>Storage, RAM and Android requirements</li>
<li>Screenshots, changelog and a step-by-step install guide</li>
<li>Download options for the launcher APK and, where needed, data packages</li>
</ul>
<h2>Credit stays with the creators</h2>
<p>Each listing is maintained by an independent porter. Creator names and project links are shown on every page, and registered partners can publish updates directly through the creator dashboard.</p>
<h2>How the site is funded</h2>
<p>PortForge is free to use. Hosting and bandwidth are paid for by advertising on download pages and clearly labelled sponsored placements. We never bundle ads or unwanted software into the files we list.</p>
HTML],
            'authors' => ['For Port Creators', <<<HTML
<h2>Bring your Android port to more players</h2>
<p>PortForge invites port creators to publish and maintain their releases here. Reach an audience that is actively looking for Android ports, keep your download page up to date, and earn a <strong>{$share}% share</strong> of the advertising revenue generated by your download pages.</p>
<h2>What you get</h2>
<ul>
<li><strong>Your port, your page.</strong> We can assign you to an existing listing or create a new one that you maintain.</li>
<li><strong>Publish updates.</strong> New builds, changelogs, requirements and tested-device notes, all from one form.</li>
<li><strong>Download-page revenue share.</strong> A {$share}% share of the revenue from ads shown on your download pages, calculated monthly and paid in USDT.</li>
<li><strong>A broader audience.</strong> Your page is listed in the catalog, the sitemap and the weekly newsletter.</li>
</ul>
<h2>How publishing works</h2>
<ol>
<li><strong>Prepare your port.</strong> A description, a few screenshots, requirements and installation notes.</li>
<li><strong>Upload your files.</strong> Share your latest build or link us to your own hosting.</li>
<li><strong>A quick moderation check.</strong> We test the launcher before it goes live.</li>
<li><strong>Reach the community.</strong> Once approved, your port is published and starts counting downloads.</li>
</ol>
<h2>How earnings are calculated</h2>
<p>Revenue share is based on the ad impressions and clicks recorded on your port download pages. The {$share}% figure is the default offer; final terms are agreed individually. Earnings depend on traffic and user interest, so we cannot promise a fixed amount.</p>
<h2>Apply to join</h2>
<p>Send us your port, a link and a short introduction using the form below. We usually reply within two business days.</p>
HTML],
            'guide' => ['Installation Guide', <<<HTML
<h2>Before you install</h2>
<p>Android ports are distributed outside the Play Store, so your device will ask for permission to install apps from an unknown source. Only enable that permission for the browser or file manager you use to download the files.</p>
<h2>Step by step</h2>
<ol>
<li><strong>Check the requirements</strong> on the port page: Android version, free storage, RAM and processor architecture (most ports need a 64-bit arm64 device).</li>
<li><strong>Download the APK</strong> using the download button. You will pass through a short sponsored page first, then a secure one-time link starts the download.</li>
<li><strong>Install the APK.</strong> Open the notification or find the file in your Downloads folder and tap Install.</li>
<li><strong>Add game data if needed.</strong> Some ports need a data package. Extract its contents to <code>/Android/obb/&lt;package-name&gt;/</code> or <code>/Android/data/&lt;package-name&gt;/</code> exactly as described in the notes.</li>
<li><strong>Launch and configure.</strong> Grant storage permission, choose resolution and controls in the launcher, then start the game.</li>
</ol>
<h2>Common questions</h2>
<h3>What does "Launcher only" mean?</h3>
<p>The download provides the launcher that runs the game, but it does not include the original game files. You need to copy those from a copy of the original game you own.</p>
<h3>Why does the game close on launch?</h3>
<p>Usually one of three reasons: the data package is in the wrong folder, the device is missing a required graphics feature (Vulkan 1.1 / OpenGL ES 3.1), or free RAM is too low. Restart the phone, close background apps and try again.</p>
<h3>Can I use a controller?</h3>
<p>Yes. Most ports accept Bluetooth gamepads (Xbox, DualShock, DualSense and generic XInput pads). Pair the controller in Android settings before launching the game.</p>
<h3>Are the files safe?</h3>
<p>We test launchers before publishing and never bundle ads or extra software into files we host. Some launchers contain anti-tamper code that security scanners may flag as a false positive — if you are unsure, do not install.</p>
<h2>Play Protect warnings</h2>
<p>Google Play Protect may warn you about apps installed from outside the Play Store. Read the warning, check the file source and continue only if you trust the page you downloaded from.</p>
HTML],
            'contact' => ['Contact', <<<HTML
<h2>Get in touch</h2>
<p>Questions about a listing, a broken download link, advertising or partnerships? Fill in the form below and we will get back to you. We aim to reply within two business days.</p>
HTML],
            'requests' => ['Request a Port', <<<HTML
<h2>Which game should we port next?</h2>
<p>Tell us which PC or console game you would like to see on Android. Requests with the game title, genre and a short reason are the most useful — and if a creator picks one up, we will mention it in the weekly newsletter.</p>
HTML],
            'dmca' => ['DMCA / Takedown', <<<HTML
<h2>Copyright concerns</h2>
<p>PortForge respects the work of game developers, publishers and port creators. We do not host pirated copies of the original games, and we do not claim ownership of third-party files listed in this catalog.</p>
<h2>Filing a request</h2>
<p>If you believe a listing or file infringes your copyright, email us with:</p>
<ul>
<li>Your name, organisation and contact details</li>
<li>The exact URL of the page or file concerned</li>
<li>A description of the copyrighted work</li>
<li>A statement that you have a good-faith belief the use is unauthorised</li>
<li>A statement, under penalty of perjury, that the information is accurate and you are the owner or authorised agent</li>
</ul>
<p>Valid requests are processed within 72 hours. Pages are unpublished while we review them, and repeat infringers are removed from the catalog.</p>
HTML],
            'privacy' => ['Privacy Policy', <<<HTML
<h2>What we collect</h2>
<p>We keep data collection to a minimum. When you browse PortForge our server logs your IP address, browser user agent, requested page and time of request for security and aggregate statistics. We do not require an account to browse or download.</p>
<h2>Cookies</h2>
<p>We use a small session cookie for security (CSRF protection) and to remember your theme preference in your browser. Advertising partners and analytics tools, when enabled by the site operator, may set their own cookies or use web beacons. You can block cookies in your browser settings.</p>
<h2>Forms</h2>
<p>When you send a message, request a port or apply to the partner program, we store the name, email address and message you provide so we can respond. Newsletter subscriptions store only your email address and can be removed at any time on request.</p>
<h2>Advertising</h2>
<p>Ads on download pages are labelled. Ad impression and click counts are stored in aggregate form; we do not build personal profiles from them. Third-party ad networks, if used, follow their own privacy policies.</p>
<h2>Your choices</h2>
<p>To ask for a copy or deletion of any information you sent us, contact the email address on the contact page.</p>
HTML],
            'terms' => ['Terms of Use', <<<HTML
<h2>Using PortForge</h2>
<p>By accessing this website you agree to these terms. PortForge is a catalog of Android ports of PC and console games. Listings are provided for information; downloads are supplied by their respective creators or hosts.</p>
<h2>Acceptable use</h2>
<ul>
<li>Do not attempt to break, overload or abuse the website or its download system.</li>
<li>Do not scrape the catalog at a rate that disrupts service for other visitors.</li>
<li>Do not use the comment section for spam, harassment or illegal content.</li>
</ul>
<h2>Third-party content</h2>
<p>Creator names, trademarks and game titles belong to their respective owners. Ports are unofficial adaptations unless stated otherwise. You are responsible for ensuring that your use of any file complies with the laws of your country and with the rights of the original game owners.</p>
<h2>No warranty</h2>
<p>The catalog is provided "as is" without warranties of any kind. We do our best to test and update listings, but we cannot guarantee that a port will work on every device configuration.</p>
<h2>Changes</h2>
<p>We may update these terms from time to time. Continuing to use the site after changes means you accept the revised terms.</p>
HTML],
            'disclaimer' => ['Disclaimer', <<<HTML
<h2>General information</h2>
<p>PortForge does not develop the games or ports listed here unless explicitly stated. All credits, version numbers and installation notes come from the respective creators or from testing done before publication.</p>
<h2>Download availability</h2>
<p>A listing does not guarantee that a download link is still online, or that a port is compatible with your device. Some launchers require game files that you must copy from a copy of the original game you legally own.</p>
<h2>Security</h2>
<p>We scan and test launchers before publishing, but no scan can prove a file is completely risk-free. Install with care and use reputable security tools. Google Play Protect and similar services may warn about apps installed outside official stores.</p>
<h2>Affiliate and advertising disclosure</h2>
<p>This site is supported by advertising. Sponsored placements are labelled. Advertisers do not influence editorial listings, ratings or comments.</p>
HTML],
        ];

        foreach ($pages as $slug => [$title, $body]) {
            $p = new Page();
            $p->slug = $slug;
            $p->title = $title;
            $p->body = $body;
            $p->updated_at = date('Y-m-d H:i:s');
            $p->save(false);
        }
    }
}
