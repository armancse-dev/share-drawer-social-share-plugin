<?php
/**
 * Plugin Name: Share Drawer
 * Description: Slide-in social share drawer with shortcode [share_drawer]
 * Version: 1.2
 * Author: Arman
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Shortcode Output
function sd_share_drawer_shortcode() {
    ob_start(); ?>
    
    <!-- Share Button -->
    <button class="sd-share-button">🔗 Share</button>

    <!-- Share Drawer -->
    <div class="sd-share-drawer">
        <div class="sd-drawer-header">
            <h2>Share options</h2>
            <span class="sd-close-btn">&times;</span>
        </div>

        <div class="sd-section">
            <h4>Share this publication</h4>

            <a class="sd-email-btn" href="mailto:?subject=<?php echo rawurlencode( get_the_title() ); ?>&body=<?php echo rawurlencode( get_permalink() ); ?>">
                <span>✉ Email Link</span>
            </a>

            <div class="sd-social-icons">
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( get_permalink() ); ?>" target="_blank" class="sd-icon fb">F</a>
                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode( get_permalink() ); ?>&text=<?php echo urlencode( get_the_title() ); ?>" target="_blank" class="sd-icon tw">X</a>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode( get_permalink() ); ?>&title=<?php echo urlencode( get_the_title() ); ?>" target="_blank" class="sd-icon li">in</a>
                <a href="https://wa.me/?text=<?php echo urlencode( get_permalink() ); ?>" target="_blank" class="sd-icon wc">We</a>
            </div>
        </div>

        <hr>

        <div class="sd-section">
            <h4>Share access to this article</h4>
            <p>
                Sharing links are not relevant where the article is open access and not
                available if you do not have a subscription.
            </p>
            <p>
                For more information view the
                <a href="https://journals.sagepub.com/page/help/social-sharing">Sage Journals article sharing page.</a>
            </p>
        </div>
    </div>
    
    <?php
    return ob_get_clean();
}
add_shortcode( 'share_drawer', 'sd_share_drawer_shortcode' );

// CSS + JS
function sd_share_drawer_assets() {
    ?>
    <style>
    /* Drawer */
    .sd-share-drawer {
        position: fixed;
        top: 87px;
        right: -400px;
        width: 360px;
        height: 100%;
        background: #fff;
        box-shadow: -2px 0 10px rgba(0,0,0,0.15);
        padding: 20px;
        transition: right 0.3s ease-in-out;
        z-index: 9999;
        overflow-y: auto;
        font-family: Arial, sans-serif;
    }
    .sd-share-drawer.open { right: 0; }

    /* Header */
    .sd-drawer-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #eee;
        margin-bottom: 15px;
    }
    .sd-drawer-header h2 {
        font-size: 20px;
        margin: 0;
    }
    .sd-close-btn {
        cursor: pointer;
        font-size: 28px;
        line-height: 1;
        color: #555;
    }

    /* Sections */
    .sd-section { margin-bottom: 20px; }
    .sd-section h4 {
        font-size: 16px;
        margin-bottom: 10px;
    }
    .sd-section p {
        font-size: 14px;
        line-height: 1.4;
        color: #333;
    }
    .sd-section a { color: #ffffff; text-decoration: none; }

    /* Email button */
    .sd-email-btn {
        display: inline-block;
        background: #002f87;
        color: #fff;
        padding: 10px 18px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 14px;
        margin-bottom: 15px;
    }

    /* Social icons row */
    .sd-social-icons {
        display: flex;
        gap: 15px;
        margin-top: 10px;
    }
    .sd-icon {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #f4f4f4;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        text-decoration: none;
        color: #333;
    }
    .sd-icon.fb { color: #3b5998; }
    .sd-icon.tw { color: #000; }
    .sd-icon.li { color: #0077b5; }
    .sd-icon.wc { color: #09b83e; }

    /* Share button inline */
    .sd-share-button {
        background: #0073e6;
        color: #fff;
        border: none;
        padding: 10px 16px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 15px;
    }
    </style>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const btn = document.querySelector(".sd-share-button");
        const drawer = document.querySelector(".sd-share-drawer");
        const closeBtn = document.querySelector(".sd-close-btn");

        if(btn){
            btn.addEventListener("click", function () {
                drawer.classList.add("open");
            });
        }
        if(closeBtn){
            closeBtn.addEventListener("click", function () {
                drawer.classList.remove("open");
            });
        }
        document.addEventListener("click", function (e) {
            if (!drawer.contains(e.target) && !btn.contains(e.target)) {
                drawer.classList.remove("open");
            }
        });
    });
    </script>
    <?php
}
add_action( 'wp_footer', 'sd_share_drawer_assets' );
