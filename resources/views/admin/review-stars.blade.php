<span class="ar-stars" role="img" aria-label="{{ $score }} out of 5 stars">
    @for($star=1;$star<=5;$star++)
        <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="{{ $star<=$score?'#f5a000':'#cbd5e1' }}"><path d="M12 1.6l3.3 6.6 7.4 1-5.4 5.3 1.3 7.3-6.6-3.5-6.6 3.5 1.3-7.3-5.4-5.3 7.4-1Z"/></svg>
    @endfor
</span>
