<?php
/**
 * Title: Ported design — contact
 * Slug: igi/port-contact
 * Inserter: no
 */
?>
<!-- wp:group {"align":"full","className":"igi-port"} -->
<div class="wp-block-group alignfull igi-port">
<!-- wp:html -->
<div class="sc-host" data-sc-name="Contact" data-dc-tpl="24"><div data-dc-tpl="13" style="font-family: &quot;Hanken Grotesk&quot;, system-ui, sans-serif; color: rgb(36, 28, 23); background: rgb(250, 248, 244); overflow-x: hidden;">

  

  
  <section data-dc-tpl="15" id="main" data-screen-label="Contact" style="position: relative; min-height: clamp(340px, 46vh, 440px); display: flex; align-items: flex-end; background: rgb(23, 18, 14);">
    <img data-dc-tpl="16" src="/wp-content/themes/igi/assets/images/ghor-water-road-context.jpg" alt="Wide road and mud-brick walls in Ghor" style="position: absolute; inset: 0px; width: 100%; height: 100%; object-fit: cover;">
    <div data-dc-tpl="17" style="position: absolute; inset: 0px; background: linear-gradient(rgba(23, 18, 14, 0.66) 0%, rgba(23, 18, 14, 0.32) 44%, rgba(23, 18, 14, 0.92) 100%);"></div>
    <div data-dc-tpl="18" style="position: relative; width: 100%; max-width: 1280px; margin: 0px auto; padding: 0px clamp(20px, 5vw, 56px) clamp(40px, 5vw, 60px);">
      <div data-dc-tpl="19" style="font-family: &quot;Spline Sans Mono&quot;, monospace; font-size: 12.5px; letter-spacing: 0.18em; text-transform: uppercase; color: rgb(237, 230, 218); margin-bottom: 18px;">Contact</div>
      <h1 data-dc-tpl="20" style="font-family: Newsreader, serif; font-weight: 400; font-size: clamp(38px, 5.2vw, 68px); line-height: 1; letter-spacing: -0.012em; color: rgb(251, 247, 240);">Get in touch</h1>
    </div>
  </section>

  
  <section data-dc-tpl="21" style="background: rgb(250, 248, 244); padding: clamp(56px, 7vw, 104px) clamp(20px, 5vw, 56px);">
    <div data-dc-tpl="22" style="max-width: 1280px; margin: 0px auto; display: flex; flex-wrap: wrap; gap: clamp(36px, 5vw, 80px);">

      
      <div data-dc-tpl="23" data-rev="" style="flex: 1 1 440px; min-width: min(100%, 440px);">
        <h2 data-dc-tpl="24" style="font-family: Newsreader, serif; font-weight: 400; font-size: clamp(24px, 3vw, 36px); line-height: 1.12; color: rgb(36, 28, 23); margin-bottom: 8px;">Send us a message</h2>
        <p data-dc-tpl="25" style="font-size: 16px; line-height: 1.6; color: rgb(106, 95, 83); margin-bottom: 28px; max-width: 34em;">Donors, partners, press, and volunteers — we read everything and reply as soon as we can.</p>
        <?php $igi_cf = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
        <?php if ( 'sent' === $igi_cf ) : ?>
        <div role="status" style="background:#eaf5ee;border:1px solid #bfe0cb;color:#1f7a4d;border-radius:8px;padding:14px 16px;margin-bottom:20px;font-size:15px;line-height:1.55;">Thank you &mdash; your message has been sent. We&rsquo;ll reply as soon as we can.</div>
        <?php elseif ( 'error' === $igi_cf ) : ?>
        <div role="alert" style="background:#fbecea;border:1px solid #e6c3bd;color:#a5342a;border-radius:8px;padding:14px 16px;margin-bottom:20px;font-size:15px;line-height:1.55;">Sorry, your message couldn&rsquo;t be sent. Please try again, or email us directly at <a href="mailto:admin@innovativeglobalimpact.org" style="color:inherit;text-decoration:underline;">admin@innovativeglobalimpact.org</a>.</div>
        <?php endif; ?>
        <form data-dc-tpl="26" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: flex; flex-direction: column; gap: 16px;">
          <input type="hidden" name="action" value="igi_contact">
          <input type="hidden" name="igi_jt" value="">
          <input type="hidden" name="igi_dt" value="">
          <div aria-hidden="true" style="position:absolute;left:-9999px;top:-9999px;width:1px;height:1px;overflow:hidden;"><label>Leave this field empty<input type="text" name="igi_hp" tabindex="-1" autocomplete="off"></label></div>
          <div data-dc-tpl="27" style="display: flex; flex-wrap: wrap; gap: 16px;">
            <label data-dc-tpl="28" style="flex: 1 1 200px; min-width: 0px; display: flex; flex-direction: column; gap: 7px;"><span data-dc-tpl="29" style="font-family: &quot;Spline Sans Mono&quot;, monospace; font-size: 11.5px; letter-spacing: 0.06em; text-transform: uppercase; color: rgb(106, 95, 83);">Name</span><input data-dc-tpl="30" type="text" name="igi_name" required class="scp8" style="font-family: &quot;Hanken Grotesk&quot;; font-size: 16px; color: rgb(36, 28, 23); background: rgb(255, 255, 255); border: 1px solid rgb(201, 188, 168); border-radius: 4px; padding: 13px 14px;"></label>
            <label data-dc-tpl="31" style="flex: 1 1 200px; min-width: 0px; display: flex; flex-direction: column; gap: 7px;"><span data-dc-tpl="32" style="font-family: &quot;Spline Sans Mono&quot;, monospace; font-size: 11.5px; letter-spacing: 0.06em; text-transform: uppercase; color: rgb(106, 95, 83);">Email</span><input data-dc-tpl="33" type="email" name="igi_email" required class="scp8" style="font-family: &quot;Hanken Grotesk&quot;; font-size: 16px; color: rgb(36, 28, 23); background: rgb(255, 255, 255); border: 1px solid rgb(201, 188, 168); border-radius: 4px; padding: 13px 14px;"></label>
          </div>
          <label data-dc-tpl="34" style="display: flex; flex-direction: column; gap: 7px;"><span data-dc-tpl="35" style="font-family: &quot;Spline Sans Mono&quot;, monospace; font-size: 11.5px; letter-spacing: 0.06em; text-transform: uppercase; color: rgb(106, 95, 83);">Message</span><textarea data-dc-tpl="36" rows="6" name="igi_message" required class="scp8" style="font-family: &quot;Hanken Grotesk&quot;; font-size: 16px; color: rgb(36, 28, 23); background: rgb(255, 255, 255); border: 1px solid rgb(201, 188, 168); border-radius: 4px; padding: 13px 14px; resize: vertical; line-height: 1.5;"></textarea></label>
          <div data-dc-tpl="37" style="display: flex; flex-wrap: wrap; align-items: center; gap: 16px; margin-top: 4px;">
            <button data-dc-tpl="38" type="submit" class="scp9" style="font-size: 15px; font-weight: 700; color: rgb(250, 248, 244); background: rgb(36, 28, 23); border-width: medium; border-style: none; border-color: currentcolor; border-image: initial; padding: 15px 32px; border-radius: 999px; cursor: pointer;">Send message</button>
            
          </div>
        </form>
        <script>
        (function(){
          var a=document.querySelector('input[name="action"][value="igi_contact"]');
          var form=a&&a.form;if(!form){return;}
          var jt=form.querySelector('input[name="igi_jt"]');
          var dt=form.querySelector('input[name="igi_dt"]');
          var t0=Date.now();
          if(jt){jt.value=Math.floor(t0/1000);}
          form.addEventListener('submit',function(){
            if(dt){dt.value=Math.round((Date.now()-t0)/1000);}
            if(jt){jt.value=Math.floor(Date.now()/1000);}
          });
        })();
        </script>
      </div>


      <div data-dc-tpl="41" data-rev="" style="flex: 1 1 300px; min-width: min(100%, 300px);">
        <div data-dc-tpl="42" style="background: rgb(255, 255, 255); border: 1px solid rgb(228, 216, 198); border-radius: 6px; padding: clamp(26px, 3vw, 40px);">
          <div data-dc-tpl="43" style="font-family: &quot;Spline Sans Mono&quot;, monospace; font-size: 12px; letter-spacing: 0.12em; text-transform: uppercase; color: rgb(99, 90, 80); margin-bottom: 22px;">Other ways to reach us</div>
          <div data-dc-tpl="44" style="display: flex; flex-direction: column; gap: 24px;">
            <div data-dc-tpl="45"><div data-dc-tpl="46" style="font-family: &quot;Spline Sans Mono&quot;, monospace; font-size: 11px; letter-spacing: 0.06em; text-transform: uppercase; color: rgb(140, 125, 106); margin-bottom: 6px;">The fastest channel</div><p data-dc-tpl="47" style="font-size: 15.5px; line-height: 1.55; color: rgb(74, 64, 54);">The form is the best way to reach us — for donations, partnerships, press, or volunteering. We read every message and route it to the right person.</p></div>
            <div data-dc-tpl="48"><div data-dc-tpl="49" style="font-family: &quot;Spline Sans Mono&quot;, monospace; font-size: 11px; letter-spacing: 0.06em; text-transform: uppercase; color: rgb(140, 125, 106); margin-bottom: 8px;">Follow</div><div data-dc-tpl="50" style="display: flex; gap: 10px;"><a href="https://www.facebook.com/profile.php?id=61575755775907" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="scpf" style="display:inline-flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:999px;border:1px solid rgb(201,188,168);background:rgb(250,248,244);color:rgb(36,28,23);text-decoration:none;"><svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.25-1.5 1.55-1.5H16V3.7c-.3-.04-1.3-.13-2.45-.13-2.43 0-4.05 1.48-4.05 4.2v2.13H6.7V13h2.75v8h4z"/></svg></a><a href="https://www.instagram.com/innovative_global_impact" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="scpf" style="display:inline-flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:999px;border:1px solid rgb(201,188,168);background:rgb(250,248,244);color:rgb(36,28,23);text-decoration:none;"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r="1.2" fill="currentColor" stroke="none"/></svg></a><a href="https://www.linkedin.com/company/innovative-global-impact" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="scpf" style="display:inline-flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:999px;border:1px solid rgb(201,188,168);background:rgb(250,248,244);color:rgb(36,28,23);text-decoration:none;"><svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3zM10 9h3.8v1.7h.05c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.78 2.65 4.78 6.1V21h-4v-5.1c0-1.2-.02-2.75-1.67-2.75-1.68 0-1.93 1.3-1.93 2.65V21h-4z"/></svg></a></div></div>
          </div>
        </div>
        <div data-dc-tpl="53" style="margin-top: 18px; background: rgb(228, 216, 198); border-radius: 6px; padding: clamp(22px, 2.5vw, 30px);">
          <div data-dc-tpl="54" style="font-family: Newsreader, serif; font-size: 21px; line-height: 1.2; color: rgb(36, 28, 23); margin-bottom: 6px;">Want to fund a pilot?</div>
          <p data-dc-tpl="55" style="font-size: 14.5px; line-height: 1.5; color: rgb(90, 80, 68); margin-bottom: 16px;">Donations are open-ended — give to any campaign, any amount.</p>
          <a data-dc-tpl="56" href="/donate/" class="scp9" style="display: inline-block; font-size: 14px; font-weight: 700; color: rgb(250, 248, 244); background: rgb(36, 28, 23); padding: 12px 24px; border-radius: 999px; text-decoration: none;">See campaigns</a>
        </div>
      </div>

    </div>
  </section>

  </div></div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
