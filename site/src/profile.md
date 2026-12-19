---
title: TwitterOAuth Profile
description: Make authenticated Twitter API requests with TwitterOAuth to fetch user profile details.
layout: base
permalink: profile.html
webComponents: true
---

# User details

The user has now authorized access to their Twitter account. The access_token is specific to the user so anytime you want to act as the user create a TwitterOAuth instance and start making requests.

## Credential storage

Pull the long-lived credentials out of storage. This example uses basic PHP sessions but your implementation should use a database like PostgreSQL/MongoDB/etc.

```php
$access_token = $_SESSION['access_token'];
```

## Authenticated requests

Now we make a TwitterOAuth instance with the user's access_token.

```php
$connection = new TwitterOAuth(CONSUMER_KEY, CONSUMER_SECRET, $access_token['oauth_token'], $access_token['oauth_token_secret']);
```

## Get account details

At this point we will use the access token that is authorized to act as the user to get their account details.

<p class="fw-semibold mb-1">Request</p>

```php
$user = $connection->get('users/me', ['user.fields' => 'created_at,description,profile_image_url,protected,public_metrics,verified']);
```

<p class="fw-semibold mb-2">
  Response <span class="badge text-bg-warning">Cached</span>
</p>
<button
  class="btn btn-outline-secondary mb-3"
  type="button"
  data-bs-toggle="collapse"
  data-bs-target="#profile-response"
  aria-expanded="false"
  aria-controls="profile-response"
>
  View response
</button>

<div class="collapse" id="profile-response">

```json
{{ me | json: 2 }}
```

</div>

You now have the authenticated user's Twitter account details.

<twitter-user class="mb-3" user="{{ jack | json | escape }}">
</twitter-user>

<twitter-status status="{{ tweet | json | escape }}">
</twitter-status>
