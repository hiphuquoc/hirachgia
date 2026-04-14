<div class="sectionBox">
    <div class="container">
        <div class="sectionBox_box">
            <div class="whyChooseUsBox">

                <div class="whyChooseUsBox_title">
                    <h2>{{ config('data_language_1.'.$language.'.why_choose_us_title') }}</h2>
                </div>

                <div class="whyChooseUsBox_list">
                    @foreach(config('data_language_1.'.$language.'.why_choose_us_items') as $whyItem)
                    <div class="whyChooseUsBox_list_item">
                        <div class="whyChooseUsBox_list_item_icon"></div>
                        <div class="whyChooseUsBox_list_item_content">
                            <div class="whyChooseUsBox_list_item_content_title">
                                <h3>{{ $whyItem['title'] }}</h3>
                            </div>
                            <div class="whyChooseUsBox_list_item_content_desc">{{ $whyItem['description'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</div>