function Remora(publisher){
    // Init
    this.publisher = publisher;
    this.url = window.location.hostname;
    this.settings = this.initSite();
    this.checkClick();

    if(localStorage.getItem('remora')){
        this.showAdvertisment();
    }
}

Remora.prototype.initSite = function(){
    if(!localStorage.getItem('remora')){
        this.fetchSettings();

        return JSON.parse(localStorage.getItem('remora'));
    }else{
        this.incrementNonVisit();

        let settingsLastUpdated = JSON.parse(localStorage.getItem('remora')).last_updated;

        if((Date.now() - 1800000) > settingsLastUpdated){
            this.fetchSettings();
        }
        return JSON.parse(localStorage.getItem('remora'));
    }
}

Remora.prototype.fetchSettings = function(){
    const {publisher} = this;
    fetch(`https://www.popeyeads.net/jscomponent/remora.php`)
    .then(res => res.json())
    .then(resJson => {
        if(resJson.type === 'success'){
            if(!localStorage.getItem('remora')){
                let info = {
                    publisher: publisher,
                    wurls: resJson.data.whitelisted_urls,
                    mv: resJson.data.min_visits,
                    miba: resJson.data.min_interval_between_ads,
                    at: resJson.data.advertisment_type,
                    aa: resJson.data.allow_adult,
                    cnv: 1,
                    lastAd: 0
                }

                info.last_updated = Date.now();
                localStorage.setItem('remora', JSON.stringify(info));
            }
        }
    })
}

Remora.prototype.checkClick = function(){
    const {checkUrl, incrementNonVisit, resetNonVisits} = this;
    window.addEventListener('click', function(e){
        if(e.target.localName !== 'a'){return;}
        
        let clickedUrl = e.target.href;
        if(checkUrl(clickedUrl)){
            incrementNonVisit();
        }else{
            resetNonVisits();
        }
    });
}

Remora.prototype.incrementNonVisit = function(){
    let settings = JSON.parse(localStorage.getItem('remora'));
    settings.cnv += 1;
    localStorage.setItem('remora', JSON.stringify(settings));

    // console.log(settings);
}

Remora.prototype.resetNonVisits = function(){
    let settings = JSON.parse(localStorage.getItem('remora'));
    settings.cnv = 0;
    localStorage.setItem('remora', JSON.stringify(settings));

    // console.log(settings);
}

Remora.prototype.checkUrl = function(url){
    let wurls = JSON.parse(localStorage.getItem('remora')).wurls;
    for(var i = 0; i < wurls.length; i++){
        if(url.includes(wurls[i])){
            return true;
        }
    }

    return false;
}

Remora.prototype.showAdvertisment = function(){
    console.log('Current non monetized visit: ', this.settings.cnv, '  Minimum visits to show ad: ', this.settings.mv);
    if(this.settings.cnv >= this.settings.mv){
        if((Date.now() - this.settings.miba * 60000) > this.settings.lastAd){
            // Now you can show ad

            var display = document.createElement('script');
            display.type = 'text/javascript';
            display.src = 'https://static.seavibes.club/tabu/display.js';
            document.body.appendChild(display);

            window.adk_pdisp = {'h' : 'xml.sweetwaves.xyz',
                'f' : 209228,
                'a' : 'YXD7I7',
                'ps' : [1],
                'cin' : 4,
                's' : 'TESTFABSUBID',
                'q' : ['TestFabQuery'],
                't' : 1};

            this.resetNonVisits();
            this.setLastAdTime();
        }

    }
}

Remora.prototype.setLastAdTime = function(){
    this.settings.lastAd = Date.now();
}