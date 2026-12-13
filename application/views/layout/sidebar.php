<!--sidebar start-->
<aside>
    <div id="sidebar" class="nav-collapse">
        <div class="leftside-navigation">
            <ul class="sidebar-menu" id="nav-accordion">
                <?php foreach ($menu as $tab) { ?>

                    <?php if (empty($tab->sub_tabs)) { ?>

                        <li>
                            <a class="<?php if ($tab->link_url == uri_string()) { echo 'active'; } ?>" href="<?php echo site_url($tab->link_url); ?>">
                                <i class="<?php echo $tab->tab_icon_class; ?>"></i>
                                <span><?php echo $tab->tab_name; ?></span>
                            </a>
                        </li>

                    <?php } else { ?>

                        <li class="sub-menu">
                            <a class="<?php if ($tab->active_link_name == $this->uri->segment(1)) { echo 'active'; } ?>" href="<?php echo $tab->link_url; ?>">
                                <i class="<?php echo $tab->tab_icon_class; ?>"></i>
                                <span><?php echo $tab->tab_name; ?></span>
                            </a>
                            <ul class="sub">
                                <?php foreach ($tab->sub_tabs as $sub) { ?>
                                    <li class="<?php if ($sub->link_url == uri_string()) { echo 'active'; } ?>">
                                        <a href="<?php echo site_url($sub->link_url); ?>"><?php echo $sub->tab_name; ?></a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </li>

                    <?php } ?>

                <?php } ?>

            </ul>
        </div>
    </div>
</aside>
<!--sidebar end-->