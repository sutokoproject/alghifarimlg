import { initHeader } from './frontend/header';
import { initHeroSliders } from './frontend/heroSlider';
import { initFitText } from './frontend/fitText';
import { initTapFeedback } from './frontend/tapFeedback';
import { initBannerSliders } from './frontend/bannerKajian';
import { initKajianFilter } from './frontend/kajianFilter';
import { initFormDonasi } from './frontend/formDonasi';
import './frontend/berita';
import './frontend/detailProgram.js';

document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initHeroSliders();
    initFitText();
    initTapFeedback();
    initBannerSliders();
    initKajianFilter();
    initFormDonasi();
});