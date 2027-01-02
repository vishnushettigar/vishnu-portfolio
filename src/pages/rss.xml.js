import rss from '@astrojs/rss';
import { published } from '../posts';

export async function GET({ site }) {
  return rss({
    site, title: 'Vishnu Shettigar', description: 'Notes on engineering and other interests',
    items: (await published()).map(({ id, data }) => ({
      title: data.title, description: data.description, pubDate: data.date, link: '/blog/' + id + '/',
    })),
  });
}
