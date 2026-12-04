# Keach Digital Agency website (preview copy)

The PHP website for Keach Digital Agency, set up here so it can be previewed on Vercel.

- `public_html/` is the website. On normal PHP hosting, upload this folder and add the rules in `htaccess-rules.txt` to the site's `.htaccess` file.
- `vercel.json` and `api/index.php` are for the Vercel preview only. Vercel does not read `.htaccess`, so these two files do the same job there. Normal PHP hosting does not use them.

## On the Vercel preview

- Pages, images, videos and redirects work.
- The lead form does not send emails, because Vercel has no mail server. After the form, the booking calendar still opens.
- The blog and the legal pages are not included: they live on WordPress.
- Search engines are asked not to index the preview, so it does not compete with the real site.
