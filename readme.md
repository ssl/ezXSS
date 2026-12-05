<p align="center">
  <img src="assets/img/header.png"><br>
  ezXSS is an easy way for penetration testers and bug
  bounty hunters to test (blind) Cross Site Scripting.<br><br>
  <img src="https://img.shields.io/github/release/ssl/ezXSS?style=flat">
  <img src="https://img.shields.io/github/issues/ssl/ezXSS?style=flat">
  <img src="https://img.shields.io/github/forks/ssl/ezXSS?style=flat">
  <img src="https://img.shields.io/github/stars/ssl/ezXSS?style=flat">
  <img src="https://img.shields.io/github/license/ssl/ezXSS?style=flat">
</p>
<hr>
ezXSS is a tool that is designed to help find and exploit cross-site scripting (XSS) vulnerabilities. One of the key features of ezXSS is its ability to identify and exploit blind XSS vulnerabilities, which can be difficult to find using traditional methods.
<br><br>
Once an ezXSS payload is placed, the user must wait until it is triggered, at which point ezXSS will store and alert the user all the information of the vulnerable page. These reports can then be used to further identify and track important data. Payloads can even be updated to make the XSS persistent, allowing to track the infected user over all visited pages and open a reverse proxy.

## Features
* Easy to use dashboard with settings, statistics, payloads, view/share/search reports
* Persistent XSS sessions with reverse proxy aslong as the browser is active
* Manage unlimited users with permissions to personal payloads & their reports
* Instant alerts via mail, Telegram, Slack, Discord or custom callback URL
* Payload builder to pick an injection type and generate the perfect snippet
* Custom extra javascript payloads
* Custom payload links to distinguish insert points
* Extract additional paths, automatic (recursive) spider, block, whitelist and more filters
* No-JS CSP beacons that still catch a blocked hit and reveal which CSP directives are allowed
* Extensions for the server (PHP) and for payloads (JavaScript), see [ezXSS-extensions](https://github.com/ssl/ezXSS-extensions)
* Secure your login with Two-factor (2FA)
* Every function behind a JSON API
* The following information can be collected on a vulnerable page:
    * The URL of the page
    * IP Address
    * Any page referer (or share referer)
    * The User-Agent
    * All Non-HTTP-Only Cookies
    * All Locale Storage
    * All Session Storage
    * Full HTML DOM source of the page
    * Page origin
    * Time of execution
    * Payload URL
    * Screenshot of the page
    * Extracted additional defined paths
    * Extracted content of links from (recursive) spider
    * Any extra custom fields (via extensions or custom JS)
* Triggers in all browsers, starting from Chrome 1+, IE 6+, Firefox 1+, Opera 10+, Safari 4+
* much much more, and, its just ez :-)

## Required
* Server or shared web hosting with PHP 7.1 or up
* MySQL or MariaDB database
* Domain name (consider a short one or check out [shortboost](https://github.com/ssl/shortboost))
* SSL Certificate to test on https websites (consider Cloudflare or Let's Encrypt for a free SSL)

## Installation
ezXSS is ez to install with Apache, NGINX or Docker
visit the [wiki](https://github.com/ssl/ezXSS/wiki) for installation instructions.

## Try it without installing
Create a free account on [ezxss.com](https://ezxss.com). No domain or server needed.

Some features are limited on the hosted service. Use it to check if ezXSS fits your work before you install it yourself.

## Sponsors
Maintenance of this project is made possible by all the contributors and sponsors.

Current and past sponsors:

<!-- sponsors --><a href="https://github.com/geeknik"><img src="https:&#x2F;&#x2F;github.com&#x2F;geeknik.png" width="60px" alt="geeknik" /></a>&nbsp;&nbsp;<a href="https://github.com/GlitchSecure"><img src="https:&#x2F;&#x2F;github.com&#x2F;GlitchSecure.png" width="60px" alt="GlitchSecure" /></a>&nbsp;&nbsp;<a href="https://github.com/zaax"><img src="https:&#x2F;&#x2F;github.com&#x2F;zaax.png" width="60px" alt="zaax" /></a>&nbsp;&nbsp;<!-- sponsors -->

<!-- past-sponsors --><a href="https://github.com/Haones"><img src="https:&#x2F;&#x2F;github.com&#x2F;Haones.png" width="40px" alt="Haones" /></a>&nbsp;<a href="https://github.com/geeknik"><img src="https:&#x2F;&#x2F;github.com&#x2F;geeknik.png" width="40px" alt="geeknik" /></a>&nbsp;<a href="https://github.com/KingComic"><img src="https:&#x2F;&#x2F;github.com&#x2F;KingComic.png" width="40px" alt="KingComic" /></a>&nbsp;<a href="https://github.com/GlitchSecure"><img src="https:&#x2F;&#x2F;github.com&#x2F;GlitchSecure.png" width="40px" alt="GlitchSecure" /></a>&nbsp;<a href="https://github.com/vaadata"><img src="https:&#x2F;&#x2F;github.com&#x2F;vaadata.png" width="40px" alt="vaadata" /></a>&nbsp;<a href="https://github.com/yoerivegt"><img src="https:&#x2F;&#x2F;github.com&#x2F;yoerivegt.png" width="40px" alt="yoerivegt" /></a>&nbsp;<a href="https://github.com/redprofession"><img src="https:&#x2F;&#x2F;github.com&#x2F;redprofession.png" width="40px" alt="redprofession" /></a>&nbsp;<a href="https://github.com/Hack-IT-BE"><img src="https:&#x2F;&#x2F;github.com&#x2F;Hack-IT-BE.png" width="40px" alt="Hack-IT-BE" /></a>&nbsp;<a href="https://github.com/zaax"><img src="https:&#x2F;&#x2F;github.com&#x2F;zaax.png" width="40px" alt="zaax" /></a>&nbsp;<!-- past-sponsors -->

<a href="https://github.com/sponsors/ssl">Become a sponsor</a> or leave a star!