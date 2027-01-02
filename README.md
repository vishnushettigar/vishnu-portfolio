# Vishnu’s portfolio and blog

Astro builds the portfolio and Markdown posts into a static site. Only dist/ is deployed to Hostinger on pushes to main. Use Node 24, npm ci, npm run dev and npm run build. The pinned Decap release is served from the same site.

## Write and publish

1. Visit https://vishnushettigar.com/admin/ on a trusted device. Choose Login with GitHub and authorize the private GitHub App as vishnushettigar.
2. Decap stores the OAuth access token in browser localStorage until logout. After expiry, sign in again. The PHP handler keeps the client secret in .portfolio-github.json above public_html on Hostinger. It discards the app private key and does not retain refresh tokens. Only the owner may register the app via /admin/github.php?setup=1 and install it on vishnu-portfolio alone.
3. Choose Blog → ＋ Post. Enter a title, summary, date and article. Tags are optional. Save creates a draft on a GitHub branch. The repository is public, including draft branches and images.
4. In Workflow move the post through In Review to Ready, then publish. This merges the post to main. Check the Deploy to Hostinger run under Actions. The date field controls ordering, not scheduling.

Posts live in src/content/blog as Markdown with title, description, date and optional tags in YAML frontmatter. Images live in public/uploads. The first published article automatically adds Latest writing to the homepage. Do not store confidential material in the repository.
