---
title: TwitterOAuth PHP Library for the Twitter REST API
description: The most popular PHP library for use with the Twitter OAuth REST API
layout: base
webComponents: true
---

<div class="page-header">
  <h1>TwitterOAuth</h1>
  <p class="lead">
    The most popular PHP library for use with the Twitter OAuth REST API.
  </p>
</div>

## Installation

### With Composer

The recommended and easy as pie method is [Composer](https://getcomposer.org/). Set up require in your project's composer.json file. Latest release: [![Latest stable version on Packagist](https://img.shields.io/packagist/v/abraham/twitteroauth.svg)](https://packagist.org/packages/abraham/twitteroauth)

```sh
composer require abraham/twitteroauth
```

Import the TwitterOAuth class.

```php
require "vendor/autoload.php";

use Abraham\TwitterOAuth\TwitterOAuth;
```

Start making API requests.

```php
$connection = new TwitterOAuth(CONSUMER_KEY, CONSUMER_SECRET, $access_token, $access_token_secret);
$content = $connection->get("users/me");
```

## Requirements

### PHP

Versions [listed](https://www.php.net/supported-versions.php) as "active support" or "security fixes" are supported.

### Dependencies

<ul class="list-group mb-3">
  <li class="list-group-item">
    <a href="https://www.php.net/manual/en/book.openssl.php">OpenSSL</a>
  </li>
  <li class="list-group-item">
    <a href="https://www.php.net/manual/en/book.curl.php">cURL</a>
  </li>
</ul>

## Authorization flow

This site is a working example. [![Sign in with Twitter](/images/sign-in-with-twitter-link.png 'Sign in with Twitter')](/redirect/) to see the flow.

## Usage

Unlike many Twitter API libraries, TwitterOAuth doesn't provide a custom function for every API method. Instead there are a couple of generic functions so that as Twitter adds features to the API you don't need to update the library. Here is an example of [GET /2/users/:id/timelines/reverse_chronological](https://docs.x.com/x-api/users/get-timeline).

<p class="fw-semibold mb-1">HTTP</p>

```http
GET https://api.x.com/2/users/12/timelines/reverse_chronological?max_results=25&exclude=replies
```

<p class="fw-semibold mb-1">TwitterOAuth</p>

```php
$posts = $connection->get("users/12/timelines/reverse_chronological", ["max_results" => 25, "exclude" => "replies"]);
```

### API versions

TwitterOAuth v9 only supports the v2 API and paths are relative to `https://api.x.com/2/`. Use TwitterOAuth v8 if you still need the v1.1 API.

## Methods

TwitterOAuth provides a couple of minimalist wrappers around Twitter's API methods.

### OAuth

Only used when authorizing access to a user's account. Includes API methods like [POST oauth/request_token](https://docs.x.com/resources/fundamentals/authentication/api-reference) and [POST oauth/access_token](https://docs.x.com/resources/fundamentals/authentication/api-reference).

<p class="fw-semibold mb-1">Example</p>

```php
$access_token = $connection->oauth("oauth/access_token", ["oauth_verifier" => "nMznkpFRTMCuNMsmALzel9FgPlmWQDWg"]);
```

### URL

This is a special wrapper that doesn't hit the API. It builds the URL where users will authorize access to their account. Only used for [GET oauth/authorize](https://docs.x.com/resources/fundamentals/authentication/api-reference#get-oauth-authorize) and [GET oauth/authenticate](https://docs.x.com/resources/fundamentals/authentication/api-reference#get-oauth-authenticate).

<p class="fw-semibold mb-1">Example</p>

```php
$url = $connection->url("oauth/authorize", ["oauth_token" => "EaQLH34YD8pgKkUiSp8RbjjOgNxIYVh7"]);
```

### GET

API methods that are HTTP GET requests. E.g. [GET /2/tweets/search/recent](https://docs.x.com/x-api/posts/search-recent-posts).

<p class="fw-semibold mb-1">HTTP</p>

```http
GET https://api.x.com/2/tweets/search/recent?query=twitterapi
```

<p class="fw-semibold mb-1">TwitterOAuth</p>

```php
$posts = $connection->get("tweets/search/recent", ["query" => "twitterapi"]);
```

### POST

API methods that are HTTP POST requests. E.g. [POST /2/tweets](https://docs.x.com/x-api/posts/create-post). Parameters are sent as JSON. Pass `['jsonPayload' => false]` as the third argument to send them form encoded instead.

<p class="fw-semibold mb-1">HTTP</p>

```http
POST https://api.x.com/2/tweets
{"text": "hello world"}
```

<p class="fw-semibold mb-1">TwitterOAuth</p>

```php
$post = $connection->post("tweets", ["text" => "hello world"]);
```

### Media

Upload images using [POST /2/media/upload](https://docs.x.com/x-api/media/upload-media). Large files and videos can use [chunked uploads](https://docs.x.com/x-api/media/initialize-media-upload).

Note: When creating the application in the Twitter Developer Portal, you must enable Read and Write privileges under Settings > User authentication settings, as otherwise Tweet creation will fail.

```php
$connection = new TwitterOAuth(CONSUMER_KEY, CONSUMER_SECRET, $access_token, $access_token_secret);
$media1 = $connection->upload('media/upload', [
    'media' => '/path/to/file/kitten.jpg',
    'media_category' => 'tweet_image',
]);
$media2 = $connection->upload('media/upload', [
    'media' => '/path/to/file/kitten.mp4',
    'media_type' => 'video/mp4',
    'media_category' => 'tweet_video',
], ['chunkedUpload' => true]);
$parameters = [
    'text' => 'Meow Meow Meow',
    'media' => ['media_ids' => [$media1->data->id, $media2->data->id]]
];
$result = $connection->post('tweets', $parameters);
```

Videos are processed after upload. Check progress with `$connection->mediaStatus($media2->data->id)` before posting.

### Direct Messages

Send a message with [POST /2/dm_conversations/with/:participant_id/messages](https://docs.x.com/x-api/direct-messages/create-dm-message-by-participant-id).

```php
$connection = new TwitterOAuth(CONSUMER_KEY, CONSUMER_SECRET, $access_token, $access_token_secret);
$result = $connection->post("dm_conversations/with/$userId/messages", ['text' => 'Hello World!']);
```

### Streaming

Streaming is not currently supported.

### Proxy

HTTP proxy support can be enabled like this.

```php
$connection = new TwitterOAuth(CONSUMER_KEY, CONSUMER_SECRET, $access_token, $access_token_secret);
$connection->setProxy([
    'CURLOPT_PROXY' => '127.0.0.1',
    'CURLOPT_PROXYUSERPWD' => '',
    'CURLOPT_PROXYPORT' => 8080,
]);
```

## Error handling

After every request you should validate it was a success.

```php
$post = $connection->post("tweets", ["text" => "hello world"]);
if ($connection->getLastHttpCode() === 201) {
    // Post created successfully
} else {
    // Handle error case
}
```

### Changing timeout settings

If you experience any timeout errors you can change the default timeout settings for cURL.

```php
$connection = new TwitterOAuth(CONSUMER_KEY, CONSUMER_SECRET, $access_token, $access_token_secret);
$connection->setTimeouts(10, 15);
```

The first parameter corresponds to the timeout for the connect phase and the second to the maximum time the request is allowed to take.

## Related projects

### &lt;twitter-user&gt; Web Component

If you are looking for an easy way to render user profiles on websites, check out [twitter-user](https://github.com/abraham/twitter-user).

<twitter-user class="mb-3" user="{{ jack | json | escape }}">
</twitter-user>

### &lt;twitter-status&gt; Web Component

If you are looking for an easy way to render tweets on websites, check out [twitter-status](https://github.com/abraham/twitter-status).

<twitter-status class="mb-3" status="{{ tweet | json | escape }}">
</twitter-status>

### TypeScript types

Easy TypeScript types for Twitter API objects with [twitter-d.ts](https://github.com/abraham/twitter-d).

### Test data in Ruby

Easily mock test Twitter data with [Faker::Twitter](https://github.com/stympy/faker/blob/master/doc/default/twitter.md).
