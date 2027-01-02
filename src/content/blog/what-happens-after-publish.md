---
title: What happens after Publish?
description: Vishnu follows a blog post from a browser tab to a live website and
  finds a familiar problem from his experiments with coding agents.
date: 2027-01-02T11:44:00.000+05:30
tags:
  - Astro
  - GitHub
  - AI
---
This post has two jobs. It introduces a few things Vishnu has been exploring lately, and it’s the first real test of the publishing system behind this blog.

For that second job, a reader opening this page is part of the test.

## A button with a long commute

Vishnu wanted to write on his own website, sign in with GitHub, and publish without opening a terminal. The interesting part was figuring out what had to happen between clicking **Publish** and seeing a new article on his phone.

In Decap CMS, this draft starts as a Markdown file on a GitHub branch. Publishing merges it into the main branch. GitHub Actions then runs Astro, which turns that one file into an article page, a listing on the blog, a link on the homepage, and an entry in the RSS feed. Hostinger serves the result.

That gives Vishnu a useful debugging question. If the article appears on the blog but a feed reader misses it, where should he look first? He can open the [RSS feed](/rss.xml) and search for the title. That one check separates a problem with the published feed from a delay in the reader.

## The same question, with coding agents

Vishnu has also been exploring how AI coding tools can work together. His experiments with [Agent Orchestrator](https://github.com/vishnushettigar/agent-orchestrator) raise a similar question. When several agents work in parallel, what counts as finished?

Imagine one agent changing an API while another updates the client. Both can pass their own tests and still disagree about the name of a field. A single request from the updated client to the updated API would catch the mismatch.

That’s the appeal of a small, concrete test. For this blog, Vishnu could spend an afternoon reading build logs. Or he could publish one post, open it from the homepage, and look for the same title in the feed.

This is that post.
