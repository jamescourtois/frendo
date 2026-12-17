---
extends: _layouts.post
section: content
order: 2
title: Can you still build a modern website with WordPress?
date: 2026-06-28
categories: [wordpress, websites]
---

**Yes.** WordPress remains a fully capable platform for building modern, fast, secure websites in 2026 — including complex online stores — but only if you treat it like the software it actually is: something that needs regular maintenance, careful plugin selection, and a baseline of security hygiene. The platform was never the risk. Neglect is.

That answer probably won't satisfy anyone who's been burned by a slow, plugin-bloated, hacked WordPress site — and plenty of people have been. So let's actually go through why the platform still holds up, where it genuinely falls short, and what separates a WordPress site that performs like it's 2026 from one that still feels like 2012.

## Isn't WordPress Kind of Old?

Yes — and that's mostly a point in its favor, not against it. WordPress launched in 2003, which makes it older than the iPhone and older than most of the JavaScript frameworks currently fighting for developer attention. It's also old enough that "it's outdated" has been said about it, incorrectly, for over a decade.

What that critique misses is how much has changed underneath the familiar name. The Gutenberg block editor, introduced in 2018, replaced the old single-textarea writing experience with a modern, modular content system. Full Site Editing arrived a few years later and let people design entire themes visually, without touching a line of PHP. And in May 2026, WordPress shipped version 7.0 — codenamed "Armstrong" — which pushed the platform further than any release in years: a rebuilt, React-based admin dashboard, a native AI infrastructure layer that connects directly to models from OpenAI, Anthropic, and Google, and a new Abilities API that lets plugins expose their functionality to AI assistants directly. This is not a project coasting on two-decade-old code. It's one still actively redefining what "content management system" means.

"Old" and "outdated" aren't the same thing. A foundation poured in 2003 that's been rebuilt and modernized nearly every year since isn't a liability — it's a track record.

## How Much of the Web Actually Runs on WordPress?

More than you'd guess, even if you already assume it's a lot. Depending on measurement methodology, WordPress currently powers somewhere between 33% and 44% of all websites on the internet, and roughly 59–63% of websites running any identifiable CMS, according to W3Techs — several multiples larger than its closest competitor, Shopify, which sits in the single digits.

Worth naming honestly: that share has dipped slightly over the past year, as SaaS builders like Wix and Shopify grow faster in percentage terms. A knowledge leader who only cites the flattering stat isn't much of one. But the practical reality hasn't changed — no other platform comes close to WordPress's combination of scale, ecosystem, and market presence, and none is likely to displace it outright anytime soon.

That scale matters for reasons beyond bragging rights. When a platform runs a meaningful share of the internet, it creates a deep, standardized talent pool of developers, designers, and agencies who all speak the same technical language. A business can switch agencies without starting from zero, hire a freelancer without a steep ramp-up period, and reasonably expect the platform to still be supported a decade from now. That continuity is exactly what gives a WordPress site a longer usable lifespan than something built on a smaller, more proprietary stack — you're not betting the site's future on one vendor's roadmap or one developer's availability.

## What Do People Actually Build on WordPress?

Two things, overwhelmingly: marketing websites and online stores.

The marketing-site use case is WordPress's original strength and still its most common one — company sites, blogs, portfolios, local business sites, publications. It's the job the CMS was built for, and it's still where WordPress feels most natural: content-first, page-based, built to be found and read.

The less obvious use case is e-commerce, through WooCommerce. Depending on which research firm you ask, WooCommerce runs somewhere between roughly 20% and 40% of e-commerce sites globally — the range is wide because different trackers count differently, but every major data source agrees WooCommerce operates more live online stores than any other platform, Shopify included. Shopify tends to lead among the largest, highest-revenue brands, where a fully hosted platform's simplicity is worth the trade-off in flexibility. WooCommerce tends to win everywhere else, especially for businesses that already have content, SEO equity, and a WordPress site, and don't want to run two separate systems for their blog and their store.

## Do You Actually Need to Know How to Code?

No — and this is the part people most consistently get wrong about WordPress.

At its core, WordPress is a content management system, which means its entire purpose is separating the people who maintain a website from the people who built it. A properly built WordPress site gives the site owner a visual editor, a media library, and a set of pre-built blocks and templates, without ever requiring a code editor. Full Site Editing extended that same no-code philosophy to the design layer itself — colors, typography, headers, footers, and layouts can all be adjusted visually.

"Properly built" is doing a lot of work in that sentence, though. WordPress is also infinitely customizable at the code level for people who want to go deeper: custom post types, custom fields, a fully headless setup using the WordPress REST API, bespoke blocks, whatever a project actually needs. That flexibility is the platform's real advantage. The same CMS that lets a small business owner update their own homepage text can also power a custom-built enterprise application — and the site owner never has to know which one they're using day to day, as long as someone built it correctly at the start.

## Why Do So Many WordPress Plugins Cause Problems?

Here's where the honest conversation about WordPress actually needs to happen, because this is the part most "is WordPress still good" articles skip.

The official WordPress Plugin Directory lists more than 68,000 free plugins. That number sounds like abundance, and it is — but abundance isn't the same as quality control. By some counts, roughly 59% of plugins in the directory, north of 34,000, haven't been updated in over two years. An unmaintained plugin doesn't just miss out on new features. It stops receiving security patches, stops getting tested against new WordPress and PHP releases, and quietly turns into exactly the kind of liability that gives WordPress its bad reputation.

This is also, not coincidentally, where nearly all of WordPress's actual security problems live. Security firm Patchstack's 2025 State of WordPress Security report attributed 91% of newly discovered WordPress vulnerabilities to plugins, not WordPress core — a figure that independent researchers have consistently placed in the 90–97% range for years. WordPress core, maintained by a large, well-resourced open-source team with a mature security-response process, is rarely where sites get breached. The long tail of the plugin directory is.

None of this is an argument against using plugins — that ecosystem is precisely what makes WordPress as flexible as it is. It's an argument for treating plugin selection like the technical decision it actually is, not a shopping trip. Before installing anything: check the "last updated" date (anything past six months to a year deserves scrutiny), weigh the active install count against how responsive the support forum actually is, and be honest about whether you need the functionality or you're solving a problem you don't have yet. Every plugin you add is a promise that someone, somewhere, keeps updating it — and on the free end of the directory, that promise increasingly doesn't get kept.

## Why Do WordPress Sites Get Hacked?

WordPress's popularity is also, mechanically, why it's such a frequent target. Security researchers estimate WordPress sites collectively face on the order of 90,000 automated attack attempts every minute — not because WordPress is uniquely weak, but because attackers build tools once and point them at whatever platform runs the largest share of the internet. That's simple math, not a verdict on the software.

What actually determines whether a given site gets compromised almost never comes down to some undiscovered core vulnerability. It comes down to a short list of basic steps a large share of site owners simply skip:

- **Leaving WordPress core, themes, and plugins out of date.** Updates frequently include security patches, and delaying them leaves known, publicly documented vulnerabilities exposed.
- **Weak or reused admin passwords**, often still paired with a default or guessable username.
- **Skipping two-factor authentication** on the login, which alone stops the majority of credential-based attacks.
- **Installing nulled or pirated premium plugins and themes** — free copies of paid products that are a well-documented way to install a backdoor along with the plugin.
- **No firewall or malware scanning**, whether through a security plugin or at the hosting level, to catch what does get through.
- **No real backup strategy**, which turns a recoverable incident into a permanent loss.

Every item on that list is something a competent developer or agency handles as a matter of course, and none of it is expensive or exotic. Most hacked WordPress sites weren't hacked because WordPress failed. They were hacked because nobody was doing basic maintenance.

## Is WordPress Actually Fast?

It can be — genuinely, competitively fast, on par with sites built on modern JavaScript frameworks. The average WordPress site, though, tells a rougher story: around 2.5 seconds to load on desktop and over 13 seconds on mobile, per Hostinger's 2026 benchmarking data. Those numbers would embarrass any platform. "Average" is doing the damage there, not WordPress itself.

The gap between an average WordPress site and a fast one comes down to a handful of decisions that have nothing to do with WordPress as software and everything to do with how it's implemented: hosting built for WordPress specifically rather than generic cheap shared hosting, a lightweight, well-coded theme instead of a bloated page-builder framework loading megabytes of unused CSS and JavaScript, proper caching at both the page and object level, compressed and lazy-loaded images, and a plugin count that reflects actual needs rather than everything that looked useful during setup. None of that is exotic engineering — it's the same performance discipline any web application needs, applied to a WordPress stack instead of a custom one.

## So, Can You Still Build a Modern Website With WordPress?

Yes. Genuinely, unreservedly yes — for a marketing site, a publication, a portfolio, or a full-scale online store, WordPress remains one of the most capable, flexible, well-supported platforms available in 2026, and the numbers back that up as much as the technology does.

Here's the whole argument in one table:

| WordPress strength | The trade-off that comes with it |
|---|---|
| Massive plugin and theme ecosystem | Quality varies enormously — most plugins in the directory are unmaintained |
| No-code content management for site owners | Only holds up if the site was properly built and scoped from the start |
| Open-source, no platform lock-in | You, or your agency, own the maintenance — not a vendor |
| The largest developer and agency talent pool in the industry | Also the largest, most automated target for attackers |
| Can be genuinely fast and modern | Only with the right hosting, theme, and plugin discipline |

What's also true is that WordPress punishes neglect more visibly than most alternatives, precisely because it's so open and so extensible. A closed, fully hosted platform makes fewer decisions available to you, which means there are fewer decisions to get wrong. WordPress hands you the whole toolbox — and a toolbox left unattended in a public plugin directory is exactly how a modern-looking site ends up running on abandoned code and reused passwords.

The platform was never really the variable. The maintenance was.

## FAQ: Quick Answers on Building With WordPress in 2026

### Is WordPress still relevant in 2026?
Yes. It still powers over 40% of all websites and around 60% of sites running an identifiable CMS, well ahead of every competitor, and its 2026 release added native AI tooling and a rebuilt admin experience.

### Is WordPress secure?
WordPress core is well-maintained and rarely the source of a breach. The real risk sits in outdated or poorly vetted plugins, which account for roughly 90–97% of reported WordPress vulnerabilities — manageable with routine updates and basic security hygiene.

### Do I need to know how to code to use WordPress?
No. A properly built WordPress site can be fully managed through its visual editor and Full Site Editing tools. Code becomes relevant only if you want custom functionality beyond what existing themes and plugins provide.

### Is WordPress good for e-commerce?
Yes, through WooCommerce, which runs more live online stores globally than any other e-commerce platform, including Shopify. Shopify tends to lead among the largest, highest-revenue brands; WooCommerce tends to win everywhere else, especially on sites that already run WordPress.

### Is WordPress slow?
Only when it's built poorly. With WordPress-specific hosting, a lightweight theme, proper caching, and a reasonable plugin count, WordPress sites perform competitively with sites built on any modern framework.
