<?php
namespace app\controllers;

use app\components\Site;
use app\models\Application;
use app\models\Genre;
use app\models\Message;
use app\models\Page;
use app\models\Port;
use app\models\RequestItem;
use app\models\Subscriber;
use Yii;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SiteController extends Controller
{
    public function actions(): array
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
                'view' => 'error',
            ],
        ];
    }

    public function actionIndex(): string
    {
        $featured = Port::featured(5);
        if (!$featured) {
            $featured = Port::top('downloads', 5);
        }
        $fresh = Port::find()->with('genre')->where(['status' => 'published'])
            ->orderBy(['created_at' => SORT_DESC, 'id' => SORT_DESC])->limit(6)->all();
        $updated = Port::find()->with('genre')->where(['status' => 'published'])
            ->orderBy(['updated_at' => SORT_DESC, 'id' => SORT_DESC])->limit(5)->all();
        $top = Port::top('downloads', 6);
        $genres = Genre::withCounts();
        $stats = [
            'ports'     => (int) Port::find()->where(['status' => 'published'])->count(),
            'downloads' => (int) Port::find()->where(['status' => 'published'])->sum('downloads'),
            'genres'    => count($genres),
        ];

        return $this->render('index', compact('featured', 'fresh', 'updated', 'top', 'genres', 'stats'));
    }

    public function actionLanguage(string $code = ''): Response
    {
        Site::setLanguage($code, true);
        $back = Yii::$app->request->referrer;
        $host = Yii::$app->request->getHostInfo();
        if (!$back || ($host && !str_starts_with($back, $host))) {
            $back = Url::to(['/site/index']);
        }
        return $this->redirect($back);
    }

    public function actionPage(string $slug): string|Response
    {
        if (!array_key_exists($slug, Page::SLUGS)) {
            throw new NotFoundHttpException(Yii::t('app', 'Page not found.'));
        }
        $page = Page::findOne(['slug' => $slug]);
        if (!$page) {
            throw new NotFoundHttpException(Yii::t('app', 'Page not found.'));
        }

        if (Yii::$app->request->isPost) {
            $this->handlePageForm($slug);
            return $this->redirect(['/site/page', 'slug' => $slug]);
        }

        $page = Site::translatedPage($page, $slug);

        return $this->render('page', ['page' => $page, 'slug' => $slug]);
    }

    private function handlePageForm(string $slug): void
    {
        $req = Yii::$app->request;
        $post = $req->post();

        // Honeypot — real visitors never fill this hidden field.
        if (trim((string) ($post['website'] ?? '')) !== '') {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Your submission could not be processed.'));
            return;
        }

        $name  = mb_substr(trim((string) ($post['name'] ?? '')), 0, 100);
        $email = mb_substr(trim((string) ($post['email'] ?? '')), 0, 160);

        if ($slug === 'authors') {
            $project = mb_substr(trim((string) ($post['project'] ?? '')), 0, 160);
            $link    = mb_substr(trim((string) ($post['link'] ?? '')), 0, 300);
            $message = mb_substr(trim((string) ($post['message'] ?? '')), 0, 3000);
            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $project === '' || $message === '') {
                Yii::$app->session->setFlash('error', Yii::t('app', 'Please fill in your name, a valid email, the project name and a short message.'));
                return;
            }
            $m = new Application();
            $m->name = $name;
            $m->email = $email;
            $m->project = $project;
            $m->link = $link;
            $m->message = $message;
            $m->status = 'new';
            $m->created_at = date('Y-m-d H:i:s');
            $m->save(false);
            Yii::$app->session->setFlash('success', Yii::t('app', 'Thanks! Your partnership application was received. We usually reply within two business days.'));
            return;
        }

        if ($slug === 'contact') {
            $subject = mb_substr(trim((string) ($post['subject'] ?? '')), 0, 200);
            $body    = mb_substr(trim((string) ($post['body'] ?? '')), 0, 4000);
            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $body === '') {
                Yii::$app->session->setFlash('error', Yii::t('app', 'Please fill in your name, a valid email, a subject and your message.'));
                return;
            }
            $m = new Message();
            $m->name = $name;
            $m->email = $email;
            $m->subject = $subject;
            $m->body = $body;
            $m->status = 'new';
            $m->created_at = date('Y-m-d H:i:s');
            $m->save(false);
            Yii::$app->session->setFlash('success', Yii::t('app', 'Your message has been sent. We will get back to you soon.'));
            return;
        }

        if ($slug === 'requests') {
            $title   = mb_substr(trim((string) ($post['title'] ?? '')), 0, 200);
            $details = mb_substr(trim((string) ($post['details'] ?? '')), 0, 2000);
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Yii::$app->session->setFlash('error', Yii::t('app', 'Please enter a valid email address or leave it empty.'));
                return;
            }
            if ($title === '' || $details === '') {
                Yii::$app->session->setFlash('error', Yii::t('app', 'Please tell us the game title and a few details.'));
                return;
            }
            $m = new RequestItem();
            $m->name = $name;
            $m->email = $email;
            $m->title = $title;
            $m->details = $details;
            $m->status = 'new';
            $m->created_at = date('Y-m-d H:i:s');
            $m->save(false);
            Yii::$app->session->setFlash('success', Yii::t('app', 'Request received! We will add it to the community wishlist.'));
            return;
        }

        Yii::$app->session->setFlash('error', Yii::t('app', 'This page does not accept submissions.'));
    }

    public function actionSubscribe(): Response
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['/site/index']);
        }
        $email = strtolower(trim((string) Yii::$app->request->post('email', '')));
        $back  = Yii::$app->request->referrer ?: Url::to(['/site/index']);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Please enter a valid email address to subscribe.'));
            return $this->redirect($back . '#newsletter');
        }
        if (!Subscriber::find()->where(['email' => $email])->exists()) {
            $s = new Subscriber();
            $s->email = $email;
            $s->created_at = date('Y-m-d H:i:s');
            try {
                $s->save(false);
            } catch (\Throwable $e) {
                // unique race — treat as subscribed
            }
        }
        Yii::$app->session->setFlash('success', Yii::t('app', "You're on the list! New ports and updates will land in your inbox."));
        return $this->redirect($back . '#newsletter');
    }

    public function actionSitemap(): string
    {
        $base = rtrim(Url::to(['/site/index'], true), '/');
        $urls = [];
        $urls[] = ['loc' => $base . '/', 'priority' => '1.0', 'changefreq' => 'daily', 'lastmod' => date('c')];
        $urls[] = ['loc' => $base . Url::to(['/catalog/index']), 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => date('c')];

        foreach (Genre::withCounts() as $g) {
            if ((int) $g->port_count > 0) {
                $urls[] = ['loc' => $base . Url::to(['/catalog/index', 'genre' => $g->slug]), 'priority' => '0.7', 'changefreq' => 'weekly', 'lastmod' => date('c')];
            }
        }
        foreach (Port::find()->where(['status' => 'published'])->orderBy(['updated_at' => SORT_DESC])->each(200) as $port) {
            $urls[] = [
                'loc' => $base . Url::to(['/port/view', 'slug' => $port->slug]),
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => date('c', strtotime($port->updated_at) ?: time()),
            ];
        }
        foreach (array_keys(Page::SLUGS) as $slug) {
            if (Page::find()->where(['slug' => $slug])->exists()) {
                $urls[] = ['loc' => $base . Url::to(['/site/page', 'slug' => $slug]), 'priority' => '0.4', 'changefreq' => 'monthly', 'lastmod' => date('c')];
            }
        }

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n    <loc>" . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n"
                . '    <lastmod>' . $u['lastmod'] . "</lastmod>\n"
                . '    <changefreq>' . $u['changefreq'] . "</changefreq>\n"
                . '    <priority>' . $u['priority'] . "</priority>\n  </url>\n";
        }
        $xml .= '</urlset>';

        Yii::$app->response->format = Response::FORMAT_RAW;
        Yii::$app->response->headers->set('Content-Type', 'application/xml; charset=UTF-8');
        return $xml;
    }

    public function actionRobots(): string
    {
        $sitemap = Url::to(['/site/sitemap'], true);
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /go/',
            'Disallow: /api/',
            'Disallow: /download/',
            'Allow: /',
            '',
            'Sitemap: ' . $sitemap,
        ];
        Yii::$app->response->format = Response::FORMAT_RAW;
        Yii::$app->response->headers->set('Content-Type', 'text/plain; charset=UTF-8');
        return implode("\n", $lines) . "\n";
    }
}
