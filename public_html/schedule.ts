import $ from 'jquery';
import './schedule.css';
import {initialise_form} from './form';

const query = new URLSearchParams(window.location.search.substring(1));
const time_type = query.get('time_type');
// FIXME: doesn't work properly if the browser is in another time zone
const connecting_time_string = query.get('connecting_time');
const reference_timestamp = (
    connecting_time_string
        ? new Date(connecting_time_string)
        : new Date()
).getTime() / 1000;
const is_arrival = time_type?.includes('arrival') ?? false;

// departure board
const $rows = $('tr[data-timestamp]');
const $filtered_rows = $rows.filter(
    function () {
        const timestamp = Number($(this).attr('data-timestamp'));
        return is_arrival ? timestamp <= reference_timestamp : timestamp >= reference_timestamp;
    }
);
($filtered_rows.length ? $filtered_rows : $rows.last())[0]?.scrollIntoView(true);

// timetable
$('.container').each(
    function () {
        const $columns = $(this).find('th[data-timestamp]');
        const $filtered_columns = $columns.filter(
            function () {
                const timestamp = Number($(this).attr('data-timestamp'));
                return is_arrival ? timestamp > reference_timestamp : timestamp >= reference_timestamp;
            }
        );
        const element = ($filtered_columns.length ? $filtered_columns : $columns.last())[0];
        if (element) {
            this.scrollLeft = element.offsetLeft - (
                is_arrival ? this.offsetWidth : $(this).find('th:first-child')[0].offsetWidth
            );
        }
        if (is_arrival) {
            this.scrollTop = $(this).find('tbody')[0].offsetHeight;
        }
    }
)

$('#go_to_top').on('click', () => window.scrollTo(0, 0));

const $query_form = $('#query_form');
const $query_form_toggle = $('#query_form_toggle');
const $label = $('label[for="query_form_toggle"]');
$label.css('display', 'initial');

$query_form.css('display', 'none');

initialise_form();
function handle_query_form_toggle() {
    let toggle = $query_form_toggle[0];
    if (toggle instanceof HTMLInputElement) {
        $query_form.css('display', toggle.checked ? 'block' : 'none');
        $label.text(toggle.checked ? 'Hide query box' : 'Change your query');
    }
}
handle_query_form_toggle();
$query_form_toggle.on(
    'change'
    , handle_query_form_toggle
);
