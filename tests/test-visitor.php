<?php namespace CommentPopularity;

/**
 * Visitor behavior tests.
 */
class Test_HMN_CP_Visitor extends \WP_UnitTestCase {

	/**
	 * @var int
	 */
	protected $user_id;

	/**
	 * @var int
	 */
	protected $post_id;

	/**
	 * @var int
	 */
	protected $comment_id;

	/**
	 * @var HMN_CP_Visitor_Member
	 */
	protected $visitor;

	public function setUp(): void {
		parent::setUp();

		$this->user_id = $this->factory->user->create(
			array(
				'role'       => 'author',
				'user_login' => 'visitor_user',
				'email'      => 'visitor-user@example.com',
			)
		);

		$role = get_role( 'author' );
		if ( $role && ! $role->has_cap( 'vote_on_comments' ) ) {
			$role->add_cap( 'vote_on_comments' );
		}

		wp_set_current_user( $this->user_id );
		$this->visitor = new HMN_CP_Visitor_Member( $this->user_id );

		$this->post_id = $this->factory->post->create();
		$this->comment_id = $this->factory->comment->create(
			array(
				'comment_post_ID'      => $this->post_id,
				'comment_author_email' => 'different-author@example.com',
			)
		);
	}

	public function tearDown(): void {
		delete_user_option( $this->user_id, 'hmn_comments_voted_on' );

		wp_delete_comment( $this->comment_id, true );
		wp_delete_post( $this->post_id, true );
		wp_delete_user( $this->user_id );

		parent::tearDown();
	}

	public function test_member_log_vote_persists_vote_data() {
		$updated = $this->visitor->log_vote( $this->comment_id, 'upvote' );

		$this->assertSame( 'upvote', $updated['last_action'] );
		$this->assertArrayHasKey( 'vote_time', $updated );

		$stored = get_user_option( 'hmn_comments_voted_on', $this->user_id );
		$this->assertSame( 'upvote', $stored[ 'comment_id_' . $this->comment_id ]['last_action'] );
	}

	public function test_member_unlog_vote_removes_vote_data() {
		$this->visitor->log_vote( $this->comment_id, 'upvote' );
		$this->visitor->unlog_vote( $this->comment_id );

		$stored = get_user_option( 'hmn_comments_voted_on', $this->user_id );

		if ( empty( $stored ) ) {
			$this->assertEmpty( $stored );
			return;
		}

		$this->assertArrayNotHasKey( 'comment_id_' . $this->comment_id, $stored );
	}

	public function test_member_vote_requires_vote_capability() {
		wp_set_current_user( 0 );
		$visitor = new HMN_CP_Visitor_Member( 0 );

		$result = $visitor->is_vote_valid( $this->comment_id, 'upvote' );

		$this->assertWPError( $result );
		$this->assertSame( 'insufficient_permissions', $result->get_error_code() );
	}
}
