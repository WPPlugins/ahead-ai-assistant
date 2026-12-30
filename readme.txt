=== Ahead Assistant – AI Chatbot & Quote Assistant ===
Contributors: carmelodiventi
Tags: chatbot, ai chatbot, live chat, lead generation, customer support
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A 24/7 AI chatbot that answers visitor questions from your own website and turns them into quote requests while you work.

== Description ==

**Ahead Assistant** puts a friendly AI chat assistant on your WordPress site. It reads your public pages, learns your services, prices and service area, and answers visitors in plain English, day and night. When someone is ready, it takes their details and what they need, and sends you the enquiry.

It is built for small businesses and trades (plumbers, electricians, cleaners, builders, landscapers and more) who miss calls and messages while they are on a job.

= What it does =

* **Answers questions 24/7** from your own content: services, areas covered, opening hours, rough prices, what to expect.
* **Collects quote requests** with the details you need, so you can call back ready to price the job.
* **Stays on topic.** It only talks about your business and says so when it does not know, instead of guessing.
* **Matches your brand.** Pick its name, colours, greeting and which side of the screen it sits on.
* **Light on your site.** One small script, loaded with `defer` in the footer, inside a Shadow DOM so it never clashes with your theme's styles.
* **Mobile friendly.** Opens full screen on phones.
* **No cookies.** The chat is kept in the visitor's browser storage so it survives a page change.

= How to start =

1. Install and activate the plugin.
2. No account yet? Ask for a **free preview** of an assistant trained on your website at [aheadassistant.com](https://aheadassistant.com/?utm_source=wordpress&utm_medium=readme#contact).
3. Paste your site key in **Settings → Ahead Assistant**. The assistant appears on your site straight away.

You change what the assistant knows and how it looks in your Ahead Assistant account, with a live preview, and you read every chat there too.

= External service =

This plugin is the WordPress connector for **Ahead Assistant**, a hosted service run by Ahead Assistant (aheadassistant.com). The assistant cannot work without it, and it needs an Ahead Assistant account (a free preview is available; ongoing use is a paid plan).

Nothing is loaded and no request is made to the service until you save a site key. After that, on the public pages of your site:

* The visitor's browser loads the assistant script from `https://aheadassistant.com/widget.js`.
* The script asks `https://aheadassistant.com/api/widget/config` for your assistant's settings. This request includes your site key and the address of your website, so the service can check the assistant is allowed on it.
* When a visitor types in the chat, their messages (and any contact details they choose to share there) are sent to `https://aheadassistant.com/api/widget/chat`, together with your site key and a random chat number. The service writes the reply with an AI model from Anthropic and stores the chat so you can read it in your account. The visitor's IP address is recorded with the chat to limit abuse.

No data is sent from your WordPress admin, and the plugin collects no data about your site or its users.

* Terms of service: [https://aheadassistant.com/terms](https://aheadassistant.com/terms)
* Privacy notice: [https://aheadassistant.com/privacy](https://aheadassistant.com/privacy)

The plugin also adds suggested wording to **Settings → Privacy** that you can copy into your own privacy policy.

== Installation ==

1. In your WordPress admin go to **Plugins → Add New**, search for "Ahead Assistant" and click **Install Now**, then **Activate**.
2. Go to **Settings → Ahead Assistant**.
3. Paste your site key (it starts with `pk_`). You will find it in your Ahead Assistant account under **Assistant**.
4. Make sure your website address is one of the sites listed in your account. The assistant only appears on those sites.
5. Visit your site: the chat button appears in the bottom corner.

== Frequently Asked Questions ==

= Do I need an account? =

Yes. The plugin connects your site to the Ahead Assistant service. You can ask for a free preview first, trained on your own website, before you pay anything.

= Where do I find my site key? =

Sign in at aheadassistant.com, open **Assistant**, and copy the key from the install code. It looks like `pk_` followed by 24 letters and numbers.

= The chat button does not appear. Why? =

Check that the key is saved and that your site's domain is listed in your Ahead Assistant account. If you use a caching or optimisation plugin, clear its cache. The assistant stays hidden, rather than showing an error, on sites it is not set up for.

= Will it slow my site down? =

No noticeable effect. The script is small, loads with `defer` in the footer, and only fetches the chat window's settings once the page has loaded.

= Does it work with page builders and caching plugins? =

Yes. It is added with the standard WordPress script functions, so it works with Elementor, Divi, the block editor, WP Rocket, LiteSpeed Cache and similar tools.

= Does it set cookies or track visitors? =

No cookies and no advertising tracking. Recent chat messages are kept in the visitor's own browser storage. Chats that visitors type are stored by Ahead Assistant so you can read them. See the [privacy notice](https://aheadassistant.com/privacy).

= Is it GDPR friendly? =

Ahead Assistant is a UK business and handles chats under UK GDPR. You are responsible for what you do with the enquiries you receive. The plugin adds suggested text for your privacy policy under **Settings → Privacy**.

= Does it add a "Powered by" link? =

No, not unless you choose it. The link is off by default; you can switch it on in the settings if you would like to support us.

== Screenshots ==

1. The assistant answering a visitor's question on a plumber's website.
2. Collecting a quote request with the customer's details.
3. Full screen chat on a phone.
4. Settings → Ahead Assistant: paste your site key.

== Changelog ==

= 1.0.1 =
* The optional credit link now only appears when the site owner has explicitly switched it on.

= 1.0.0 =
* First release: adds the Ahead Assistant chat to your site with a site key, optional credit link, and suggested privacy policy text.

== Upgrade Notice ==

= 1.0.1 =
The optional credit link now only appears when you have explicitly switched it on.

= 1.0.0 =
First release.
