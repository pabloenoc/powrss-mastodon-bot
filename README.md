# Mastodon Bot

This is the source for the powRSS Mastodon account.

It automates the process of fetching blog posts from the [powRSS](https://powrss.com) database and sharing these to Mastodon.

The bot uses the cURL library for PHP. It is deployed to the same VPS hosting powRSS, executed via a cronjob.

## Prerequisites

- A Mastodon account
- A Mastodon access token

I followed [this guide](https://lefevre.dev/posts/easily-publish-post-mastodon-php/) from Franck Lefèvre to get the account set up.

## Deployment

This project used to be deployed to Dokku, but that added unnecessary complexities to a small script like this one. Instead it is deployed "manually" when I make changes via the `deploy.sh` script.

The name of the server must be set in a `~/.ssh/config` file for it to work properly.

## Environment Variables

The bot relies on two environment variables.

- MASTODON_INSTANCE
- MASTODON_ACCESS_TOKEN

These have been set in the crontab.





