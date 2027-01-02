import { getCollection, type CollectionEntry } from 'astro:content';

export async function published() {
  const posts = await getCollection('blog', post => !post.data.draft);
  return posts.sort((a, b) => b.data.date.valueOf() - a.data.date.valueOf());
}

export function metadata(post: CollectionEntry<'blog'>) {
  const date = post.data.date.toLocaleDateString('en-GB', {
    day: 'numeric', month: 'short', year: 'numeric', timeZone: 'Asia/Kolkata',
  });
  const words = post.body?.trim().split(/\s+/).length || 0;
  return date + ' · ' + Math.max(1, Math.ceil(words / 220)) + ' min read';
}
