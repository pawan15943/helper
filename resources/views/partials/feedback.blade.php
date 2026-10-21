<section class="fb {{ isset($tool) ? 'wrap-wide' : 'wrap' }}" id="feedback" data-notr data-page="{{ $pageKey }}" data-url="{{ route('feedback') }}">
  <div class="fb-card">
    {{-- step 1: one tap saves --}}
    <div class="fb-form">
      <h3>{{ bi('Was this page helpful?', 'क्या यह पेज काम का था?') }}</h3>
      <div class="fb-yesno" role="group" aria-label="Was this page helpful?" data-hi-aria-label="क्या यह पेज काम का था?">
        <button type="button" class="fb-vote" data-helpful="1" aria-pressed="false"><span class="emo" aria-hidden="true">👍</span>{{ bi('Yes', 'हाँ') }}</button>
        <button type="button" class="fb-vote" data-helpful="0" aria-pressed="false"><span class="emo" aria-hidden="true">👎</span>{{ bi('No', 'नहीं') }}</button>
      </div>
      <p class="fb-err" role="alert" hidden>{{ bi('Could not send. Please try again.', 'भेज नहीं पाए। फिर से कोशिश करें।') }}</p>
    </div>

    {{-- step 2: optional comment + email --}}
    <form class="fb-more" hidden novalidate>
      <p class="fb-saved">{{ bi('Saved. Want to tell us more?', 'सेव हो गया। कुछ और बताना चाहें?') }}</p>
      <textarea name="comment" rows="3" maxlength="1000" placeholder="What can we do better? (optional)" data-hi-placeholder="हम क्या बेहतर करें? (ज़रूरी नहीं)" aria-label="Comment" data-hi-aria-label="आपकी बात"></textarea>
      <input name="email" type="email" inputmode="email" autocomplete="email" maxlength="190" placeholder="Email, if you want a reply (optional)" data-hi-placeholder="जवाब चाहिए तो ईमेल (ज़रूरी नहीं)" aria-label="Email" data-hi-aria-label="ईमेल">
      {{-- honeypot: hidden from people, bots fill it --}}
      <div class="fb-hp" aria-hidden="true"><label>Website <input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
      <div class="fb-acts">
        <button type="submit" class="fb-send">{{ bi('Send', 'भेजें') }}</button>
        <button type="button" class="fb-skip">{{ bi('No thanks', 'रहने दें') }}</button>
      </div>
    </form>

    <div class="fb-done" hidden>
      <span class="emo" aria-hidden="true">🙏</span>
      <h3>{{ bi('Thanks! We read every message.', 'धन्यवाद! हम हर संदेश पढ़ते हैं।') }}</h3>
    </div>
  </div>
</section>
