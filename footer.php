<?php if (!defined('PLX_ROOT')) exit; ?>

	<footer class="footer">
		<div class="container">

			<section>
				<div class="grid">
					<div class="col sml-12 med-4">
						<strong>About PluXml</strong>
						<ul class="unstyled-list">
							<li><a title="About" href="https://pluxml.org/static2/about-pluxml">About</a></li>
							<li><a title="Documentation" href="https://wiki.pluxml.org">Documentation</a></li>
							<li><a title="Support Us" href="https://pluxml.org/static3/support-us">Support Us</a></li>
						</ul>
					</div>
					<div class="col sml-12 med-4">
						<strong>Contact</strong>
						<ul class="unstyled-list">
							<li><a title="Email" href="https://pluxml.org/contact">Contact</a></li>
							<li><a title="Mastodon" href="https://hachyderm.io/@pluxml">Mastodon</a></li>
						<ul>
					</div>
					<div class="col sml-12 med-4">
						<strong>Community</strong>
						<ul class="unstyled-list">
							<li><a title="Forum" href="https://forum.pluxml.org">Forum</a></li>
							<li><a title="Plugins & Themes" href="https://ressources.pluxml.org">Plugins & Themes</a></li>
						</ul>
					</div>
				</div>
			</section>

			<section>
				<p>
					<?php $plxShow->mainTitle('link'); ?> - <?php $plxShow->subTitle(); ?> &copy; GNU General Public License
				</p>
				<p>
					<?php $plxShow->lang('POWERED_BY') ?>&nbsp;<a href="http://pluxml.org" title="<?php $plxShow->lang('PLUXML_DESCRIPTION') ?>">PluXml</a>
				</p>
				<ul class="inline-list">
					<li><a href="<?php $plxShow->urlRewrite('feed.php?rss') ?>" title="<?php $plxShow->lang('ARTICLES_RSS_FEEDS'); ?>"><?php $plxShow->lang('ARTICLES'); ?></a></li>
					<li><a href="<?php $plxShow->urlRewrite('feed.php?rss/commentaires'); ?>" title="<?php $plxShow->lang('COMMENTS_RSS_FEEDS') ?>"><?php $plxShow->lang('COMMENTS'); ?></a></li>
					<li><a href="<?php $plxShow->urlRewrite('#top') ?>" title="<?php $plxShow->lang('GOTO_TOP') ?>"><?php $plxShow->lang('TOP') ?></a></li>
				</ul>
			</div>
		</section>

	</footer>

</body>

</html>
