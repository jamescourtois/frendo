---
extends: _layouts.post
section: content
order: 1
title: What is the difference between a website and a web app?
date: 2026-06-28
categories: [websites, custom-web-apps]
---

# Website vs. Web App: The Rule and the Exceptions

Every browser tab looks basically the same: text, images, and buttons, rendered by the same engine, delivered over the same protocol. So when someone asks "is this a website or a web app?", most explanations reach for one simple test: if you're logging in to see your own stuff, it's an app. If everyone sees the same stuff, it's a website.

It's a good rule. Go to Google.com and search for something, and you'll mostly see what anyone else searching the same term sees, that's a website. Log into Facebook, and you see a feed that exists nowhere else on the internet, built just for you, that's a web app. Most people can sort 90% of the internet into one bucket or the other using nothing more than that test.

It's just not a complete rule, and the exceptions are more instructive than the rule itself.

## Where the login test falls apart

Browse Airbnb's listings and you don't need an account, everyone sees roughly the same search results for the same dates and city. By the "same for everyone" test, that would make Airbnb a website. Nobody calls it that; it's a web app, full stop. Open a Figma file someone shared with "anyone with the link can view," and you're looking at a fully interactive design tool with no login required at all. And Google has quietly broken its own example over the years: search results are shaped by your location and, increasingly, by your account and session history, so "two people search the same thing and get the same results" is less true every year than it used to be.

The login test isn't wrong, exactly, it's measuring a symptom instead of the underlying cause. The real distinction is architectural. A website serves the same content to whoever asks for it, built mostly on the server and shipped to the browser as a finished document. A web app maintains state: it remembers who you are, what you did last, what's sitting in your cart, and it does a meaningful share of its work inside your browser rather than on a server somewhere. A login is usually how that state gets attached to a specific person, which is why the heuristic works most of the time. But you can have state, and therefore an app, without a login wall, the way Airbnb and Figma do, and you can have a login without much state at all: a newsletter paywall is still basically a website with a lock on the door.

> "If you're logging in to see your stuff, it's an app. If everyone sees the same stuff, it's a website."

That's still the fastest gut check there is. Just don't mistake it for the whole explanation.

## Websites are built to be shared. Web apps are built to be secure.

Once you're past the definition, the practical differences matter more than the technical ones. Websites are meant to be shared. They're inclusive by default, you put up an address and the entire world is invited to visit, and when people arrive, you broadcast the same message to all of them. Web apps flip that instinct entirely: you require logins, you write rules, and you deliberately keep almost everyone out except the person the data actually belongs to. Because the open web wasn't designed with "keep people out" as a default, doing that well takes real, ongoing engineering effort.

## Deep dive: Why web apps have more to defend

A static website serves the same text and images to everyone, with no database and no accounts behind it, so there's very little for an attacker to actually go after. Security people call this a small "attack surface", few doors, and none of them lead anywhere interesting. A web app is a different animal: it has a database full of user information, a login system that can be probed and guessed at, and a constant stream of requests arriving from an untrusted internet. That's a much bigger attack surface, with much more worth defending.

That's not a reason to panic, it's a reason for real engineering discipline, and most of it is handled automatically today. CSRF tokens stop attackers from tricking a logged-in user's own browser into taking actions they never intended. Parameterized queries, or an ORM that generates them for you, block SQL injection by refusing to treat a user's typed input as executable code. Secure, HTTP-only session cookies make it much harder for a stolen script to hijack someone's login. None of that is optional. It's the baseline cost of building something people log into.

## One product, two faces

If you run WordPress, you actually own both a website and a web app, and the split maps cleanly onto everything above. The public side, the pages, posts, and images any visitor can see, is the website. WP Admin, where you log in to write posts, install plugins, and change settings, is the web app: locked down, built for an audience of exactly one, and, not coincidentally, the part attackers actually target, because it's where the larger attack surface lives.

Amazon runs the same trick without most people noticing the seam. Browse product pages and search results with no account, and you're looking at something close to a website, largely the same for every visitor searching the same term. Log in, and your cart, order history, saved addresses, and personalized recommendations turn that same domain into a full web app. One URL, two entirely different products, depending on whether you're signed in.

## Deeper dive: Where the app actually runs

There's a second, unrelated axis worth knowing, and it has nothing to do with logins: browser versus device. An App Store app is built for one platform, iOS or Android, using that platform's own tools, and it runs at the device level. A web app runs entirely inside a browser, and because the browser is already installed on every phone, your web app already works on iPhone and Android without being built twice.

You can even install a web app so it behaves like an ordinary phone app, icon on the home screen and all. That's called a Progressive Web App, or PWA, and it's had a rockier road on iPhone than on Android. A lot of the "PWAs are basically dead on iOS" commentary still floating around is a few years out of date. Apple has closed a real amount of that gap since 2023: home screen web apps can now send push notifications, show a badge count on their icon, hold onto far more offline data than they used to, and keep the screen awake during use, all added gradually through Safari 17 and 18.4. Starting with iOS 26, Apple went further still and made every site saved to the home screen open as its own standalone app window by default, whether or not the developer built a proper PWA.

What hasn't changed: there's still no automatic "install this" prompt the way Android offers one, so getting onto someone's home screen still takes a deliberate "Add to Home Screen" tap, and background sync for actions completed while offline still isn't supported. The honest 2026 version of this story isn't "PWAs are stuck" or "PWAs have won", it's narrower than most people assume, it hasn't fully closed, and it's worth checking again in another year rather than assuming either extreme.

## Which one should you actually build?

If you're deciding rather than just curious: start with a website if the job is telling people something, your work, your menu, your portfolio, your pitch. It's cheaper to build, far simpler to secure, and search engines can actually read it. Reach for a web app only once you need to remember something about a specific visitor between sessions, their cart, their settings, their data, because that's the moment you take on a login system, a database, and everything above about attack surface, whether or not you ever call it an "app." Plenty of products start life as a website with a simple contact form and grow a login-gated app around one feature at a time. Very few succeed by building the app first and bolting a public website on afterward.

## Key takeaways

- The "log in to see your stuff" rule is a solid starting heuristic, but audience and server-vs-client architecture, not login alone, is the real dividing line.
- Websites are public and built for reach; web apps are locked down and built around one specific user's data.
- Web apps carry a larger attack surface than static websites, which is why modern frameworks bake in protections like CSRF tokens and parameterized queries by default.
- Web-vs-native-app is a separate question from website-vs-web-app, and it's shifting: iOS has closed real ground on PWAs since 2023, even though it still lags Android.
- Start with a website when the goal is reach. Build the app once you need to remember something about the person on the other end.
