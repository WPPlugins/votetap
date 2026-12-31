<?php
/**
 * @package VoteTap
 */
defined( 'ABSPATH' ) || exit;

return array(
	'like' => __( 'Like', 'votetap' ),
	'dislike' => __( 'Dislike', 'votetap' ),
	'yes' => __( 'Yes', 'votetap' ),
	'no' => __( 'No', 'votetap' ),
	'question' => __( 'Was this helpful?', 'votetap' ),
	/* translators: %s: Percentage of voters who made the same choice. */
	'matches' => __( '%s of readers agree.', 'votetap' ),
	'voting' => __( 'Voting', 'votetap' ),
	'positive' => __( 'Positive votes', 'votetap' ),
	'total' => __( 'Votes', 'votetap' ),
	'added' => __( 'Vote recorded.', 'votetap' ),
	'removed' => __( 'Vote removed.', 'votetap' ),
	'noUndo' => __( 'Removing votes is disabled.', 'votetap' ),
	'noChange' => __( 'Changing votes is disabled.', 'votetap' ),
	'login' => __( 'Sign in to vote.', 'votetap' ),
	'cookies' => __( 'Allow cookies to vote as a guest.', 'votetap' ),
	'expired' => __( 'Please refresh this page and try again.', 'votetap' ),
	'unavailable' => __( 'Voting is unavailable here.', 'votetap' ),
	'storage' => __( 'Your vote could not be saved. Please try again.', 'votetap' ),
	'loadingError' => __( 'Could not load voting buttons.', 'votetap' ),
	'retry' => __( 'Try again', 'votetap' ),
);
