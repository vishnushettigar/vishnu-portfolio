# Vishnu’s portfolio and blog

Astro builds the portfolio and Markdown posts into a static site. Only dist/ is deployed to Hostinger on pushes to main. Use Node 24, npm ci, npm run dev and npm run build. The pinned Decap release is served from the same site.

## Write and publish

1. Visit https://vishnushettigar.com/admin/ on a trusted device. Choose Login with GitHub. The popup is a custom token form on the same site.
2. Create an expiring fine-grained token on GitHub. Select only vishnushettigar/vishnu-portfolio and give Contents and Pull requests read and write permission. Enter it in the popup. Never commit a token. Decap retains it in localStorage until logout. Scripts on this origin can access that storage. Revoke the token on GitHub if the device is lost or compromised.
3. Choose Blog → ＋ Post. Enter a title, summary, date and article. Tags are optional. Save creates a draft on a GitHub branch. The repository is public, including draft branches and images.
4. In Workflow move the post through In Review to Ready, then publish. This merges the post to main. Check the Deploy to Hostinger run under Actions. The date field controls ordering, not scheduling.

Posts live in src/content/blog as Markdown with title, description, date and optional tags in YAML frontmatter. Images live in public/uploads. The first published article automatically adds Latest writing to the homepage. Do not store confidential material in the repository.
