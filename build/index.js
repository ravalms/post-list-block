(function (wp) {
    var __ = wp.i18n.__;
    var useBlockProps = wp.blockEditor.useBlockProps;
    var InspectorControls = wp.blockEditor.InspectorControls;
    var PanelBody = wp.components.PanelBody;
    var DatePicker = wp.components.DatePicker;
    var SelectControl = wp.components.SelectControl;
    var RangeControl = wp.components.RangeControl;
    var Fragment = wp.element.Fragment;

    wp.blocks.registerBlockType('plb/post-list', {
        edit: function (props) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;

            var postsToShow = attributes.postsToShow;
            var eventStartDate = attributes.eventStartDate;
            var eventEndDate = attributes.eventEndDate;
            var difficultyFilter = attributes.difficultyFilter;

            return wp.element.createElement(
                Fragment,
                null,

                wp.element.createElement(
                    InspectorControls,
                    null,

                    wp.element.createElement(
                        PanelBody,
                        { title: __('Settings', 'plb') },

                        // POSTS TO SHOW
                        wp.element.createElement(RangeControl, {
                            label: __('Number of posts to show', 'plb'),
                            value: postsToShow,
                            min: 1,
                            max: 20,
                            onChange: function (value) {
                                setAttributes({ postsToShow: value });
                            }
                        }),

                        // EVENT START DATE
                        wp.element.createElement("div", { style: { marginBottom: "20px" } },
                            wp.element.createElement("label", null, "Event Start Date"),
                            wp.element.createElement(DatePicker, {
                                currentDate: eventStartDate,
                                onChange: function (value) {
                                    setAttributes({ eventStartDate: value });
                                }
                            })
                        ),

                        // EVENT END DATE
                        wp.element.createElement("div", { style: { marginBottom: "20px" } },
                            wp.element.createElement("label", null, "Event End Date"),
                            wp.element.createElement(DatePicker, {
                                currentDate: eventEndDate,
                                onChange: function (value) {
                                    setAttributes({ eventEndDate: value });
                                }
                            })
                        ),

                        // DIFFICULTY DROPDOWN (unchanged)
                        wp.element.createElement(SelectControl, {
                            label: __('Difficulty Level Filter', 'plb'),
                            value: difficultyFilter,
                            options: [
                                { label: 'All', value: 'all' },
                                { label: 'Easy', value: 'easy' },
                                { label: 'Medium', value: 'medium' },
                                { label: 'Hard', value: 'hard' },
                            ],
                            onChange: function (value) {
                                setAttributes({ difficultyFilter: value });
                            }
                        })
                    )
                ),

                // BLOCK PREVIEW
                wp.element.createElement(
                    "div",
                    useBlockProps(),
                    "Filtering posts from: " +
                    (eventStartDate ? eventStartDate : "ANY") +
                    " to " +
                    (eventEndDate ? eventEndDate : "ANY") +
                    " | Difficulty: " +
                    difficultyFilter
                )
            );
        },

        save: function () {
            return null;
        }
    });
})(window.wp);
