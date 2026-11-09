<script>
  (function(d,t) {
    var BASE_URL="https://app.chatwoot.com";
    var g=d.createElement(t),s=d.getElementsByTagName(t)[0];
    g.src=BASE_URL+"/packs/js/sdk.js";
    g.async = true;
    s.parentNode.insertBefore(g,s);
    g.onload=function(){
      window.chatwootSDK.run({
        websiteToken: '9DGp5hxrNVgvZvcr6ZybDFYF',
        baseUrl: BASE_URL
      })
    }
  })(document,"script");
</script>

<script>
    // Function to open the Chatway widget programmatically
    function openLiveChat() {
        if (window.Chatway) {
            window.Chatway.open(); // Open the Chatway widget
        } else {
            console.log('Chatway widget is not loaded.');
        }
    }

    // Optional: Add an event listener to ensure Chatway is initialized
    document.addEventListener("DOMContentLoaded", () => {
        if (!window.Chatway) {
            console.log('Chatway widget is not yet loaded.');
        }
    });
</script>
