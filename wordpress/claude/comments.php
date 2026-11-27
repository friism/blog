<?php
if ( post_password_required() ) {
	return;
}
if ( have_comments() ) {
	echo '<h2 class="comments-title">Comments</h2>';
	wp_list_comments( array( 'type' => 'comment', 'avatar_size' => 30, 'style' => 'div', 'callback' => 'claude_comment', 'end-callback' => 'claude_comment_end' ) );
}
if ( ! comments_open() && get_comments_number() ) {
	echo '<p class="m">Comments are closed.</p>';
}
comment_form( array( 'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title">', 'title_reply_after' => '</h2>' ) );
