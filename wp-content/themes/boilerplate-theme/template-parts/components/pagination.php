<?php 
  echo paginate_links( array(
      'base'         => isset($args['base']) ? $args['base'] : str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
      'total'        => $args['total'] ? $args['total'] : 1,
      'current'      => $args['current'] ? $args['current'] : max( 1, get_query_var('paged') ),
      'format'       => '?paged=%#%',
      'show_all'     => false,
      'type'         => 'list',
      'end_size'     => 3,
      'mid_size'     => 3,
      'prev_next'    => true,
      'prev_text'    => sprintf( '<i></i> %1$s', __( '<', 'text-domain' ) ),
      'next_text'    => sprintf( '%1$s <i></i>', __( '>', 'text-domain' ) ),
      'add_args'     => false,
      'add_fragment' => '',
  ));
?>