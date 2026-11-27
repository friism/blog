<?php
if ( post_password_required() ) {
	return;
}
if ( have_comments() ) {
	echo '<h3>Comments</h3>';
	wp_list_comments( array( 'type' => 'comment', 'avatar_size' => 30, 'style' => 'div', 'callback' => 'claude_comment', 'end-callback' => 'claude_comment_end' ) );
}
if ( ! comments_open() && get_comments_number() ) {
	echo '<p class="m">Comments are closed.</p>';
}
comment_form();
