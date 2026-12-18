import { initHeader } from './frontend/header';
import { initHeroSliders } from './frontend/heroSlider';
import { initDonationSliders } from './frontend/donationSlider';
import { initFitText } from './frontend/fitText';
import { initTapFeedback } from './frontend/tapFeedback';
import { initBannerSliders } from './frontend/bannerKajian';
import { initKajianFilter } from './frontend/kajianFilter';
import { initFormDonasi } from './frontend/formDonasi';
import './frontend/berita';

document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initHeroSliders();
    initDonationSliders();
    initFitText();
    initTapFeedback();
    initBannerSliders();
    initKajianFilter();
    initFormDonasi();
});