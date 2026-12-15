const WEEKDAYS = ['M', 'T', 'W', 'T', 'F', 'S', 'S'];

const formatDateKey = date => {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
};

const formatMonthTitle = (year, month) =>
    new Date(year, month, 1).toLocaleDateString('en-US', {
        month: 'long',
        year: 'numeric',
    });

const formatDayHeading = dateKey => {
    const [year, month, day] = dateKey.split('-').map(Number);
    return new Date(year, month - 1, day).toLocaleDateString('en-US', {
        weekday: 'short',
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
};

const formatTimeRange = activity => {
    if (!activity.start_time || !activity.end_time) return '';
    return `${activity.start_time.slice(0, 5)} – ${activity.end_time.slice(0, 5)}`;
};

export const setupLotActivityCalendar = container => {
    if (!container) {
        return { renderLot: () => {} };
    }

    let currentLot = null;
    const today = new Date();
    const todayKey = formatDateKey(today);
    let viewYear = today.getFullYear();
    let viewMonth = today.getMonth();
    let selectedDateKey = todayKey;
    let monthTransition = null;
    let animateDayEvents = false;

    const getActivitiesByDate = () => {
        const grouped = new Map();
        const activities = currentLot?.activities ?? [];

        activities.forEach(activity => {
            const key = String(activity.scheduled_date ?? '').slice(0, 10);
            if (!key) return;
            if (!grouped.has(key)) grouped.set(key, []);
            grouped.get(key).push(activity);
        });

        return grouped;
    };

    const pickDefaultSelectedDay = activitiesByDate => {
        const monthPrefix = `${viewYear}-${String(viewMonth + 1).padStart(2, '0')}-`;
        if (todayKey.startsWith(monthPrefix) && activitiesByDate.has(todayKey)) {
            return todayKey;
        }

        const firstScheduledInMonth = [...activitiesByDate.keys()]
            .filter(key => key.startsWith(monthPrefix))
            .sort()[0];

        if (firstScheduledInMonth) {
            return firstScheduledInMonth;
        }

        return todayKey.startsWith(monthPrefix) ? todayKey : `${monthPrefix}01`;
    };

    const render = () => {
        container.replaceChildren();

        const activitiesByDate = getActivitiesByDate();
        const monthPrefix = `${viewYear}-${String(viewMonth + 1).padStart(2, '0')}-`;
        const monthCount = [...activitiesByDate.entries()]
            .filter(([key]) => key.startsWith(monthPrefix))
            .reduce((sum, [, list]) => sum + list.length, 0);

        if (!selectedDateKey || !selectedDateKey.startsWith(monthPrefix)) {
            selectedDateKey = pickDefaultSelectedDay(activitiesByDate);
        }

        const card = document.createElement('section');
        card.className = 'lot-calendar-card';

        const header = document.createElement('div');
        header.className = 'lot-calendar-header';

        const headingCopy = document.createElement('div');
        const title = document.createElement('h3');
        title.className = 'lot-calendar-title';
        title.textContent = 'Activity calendar';

        const subtitle = document.createElement('p');
        subtitle.className = 'lot-calendar-subtitle';
        if (monthTransition === 'next') subtitle.classList.add('is-animating-next');
        if (monthTransition === 'prev') subtitle.classList.add('is-animating-prev');
        const activityLabel = monthCount === 1 ? 'activity' : 'activities';
        subtitle.textContent = `${formatMonthTitle(viewYear, viewMonth)} · ${monthCount} ${activityLabel}`;

        headingCopy.append(title, subtitle);

        const nav = document.createElement('div');
        nav.className = 'lot-calendar-nav';

        const prevButton = document.createElement('button');
        prevButton.type = 'button';
        prevButton.className = 'lot-calendar-nav-btn';
        prevButton.setAttribute('aria-label', 'Previous month');
        prevButton.innerHTML = '<span class="material-icons" aria-hidden="true">chevron_left</span>';
        prevButton.addEventListener('click', () => {
            if (viewMonth === 0) {
                viewMonth = 11;
                viewYear -= 1;
            } else {
                viewMonth -= 1;
            }
            monthTransition = 'prev';
            animateDayEvents = true;
            selectedDateKey = pickDefaultSelectedDay(activitiesByDate);
            render();
        });

        const nextButton = document.createElement('button');
        nextButton.type = 'button';
        nextButton.className = 'lot-calendar-nav-btn';
        nextButton.setAttribute('aria-label', 'Next month');
        nextButton.innerHTML = '<span class="material-icons" aria-hidden="true">chevron_right</span>';
        nextButton.addEventListener('click', () => {
            if (viewMonth === 11) {
                viewMonth = 0;
                viewYear += 1;
            } else {
                viewMonth += 1;
            }
            monthTransition = 'next';
            animateDayEvents = true;
            selectedDateKey = pickDefaultSelectedDay(activitiesByDate);
            render();
        });

        nav.append(prevButton, nextButton);
        header.append(headingCopy, nav);

        const weekdays = document.createElement('div');
        weekdays.className = 'lot-calendar-weekdays';
        WEEKDAYS.forEach(dayLabel => {
            const cell = document.createElement('span');
            cell.textContent = dayLabel;
            weekdays.append(cell);
        });

        const grid = document.createElement('div');
        grid.className = 'lot-calendar-grid';
        if (monthTransition === 'next') grid.classList.add('is-animating-next');
        if (monthTransition === 'prev') grid.classList.add('is-animating-prev');

        const startOffset = (new Date(viewYear, viewMonth, 1).getDay() + 6) % 7;
        for (let i = 0; i < startOffset; i += 1) {
            const spacer = document.createElement('span');
            spacer.className = 'lot-calendar-spacer';
            spacer.setAttribute('aria-hidden', 'true');
            grid.append(spacer);
        }

        const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
        for (let day = 1; day <= daysInMonth; day += 1) {
            const dateKey = `${monthPrefix}${String(day).padStart(2, '0')}`;
            const dayActivities = activitiesByDate.get(dateKey) ?? [];
            const dayButton = document.createElement('button');
            dayButton.type = 'button';
            dayButton.className = 'lot-calendar-day';
            dayButton.textContent = String(day);

            if (dayActivities.length > 0) {
                dayButton.classList.add('has-activity');
            }
            if (dateKey === todayKey) {
                dayButton.classList.add('is-today');
            }
            if (dateKey === selectedDateKey) {
                dayButton.classList.add('is-selected');
            }

            const countNote = dayActivities.length > 0
                ? `, ${dayActivities.length} ${dayActivities.length === 1 ? 'activity' : 'activities'}`
                : '';
            dayButton.setAttribute('aria-label', `${formatDayHeading(dateKey)}${countNote}`);
            dayButton.setAttribute('aria-pressed', String(dateKey === selectedDateKey));

            dayButton.addEventListener('click', () => {
                selectedDateKey = dateKey;
                animateDayEvents = true;
                render();
            });

            grid.append(dayButton);
        }

        const legend = document.createElement('div');
        legend.className = 'lot-calendar-legend';
        legend.innerHTML = `
            <span class="lot-calendar-legend-item">
                <span class="lot-calendar-legend-swatch is-empty" aria-hidden="true"></span>
                No activity
            </span>
            <span class="lot-calendar-legend-item">
                <span class="lot-calendar-legend-swatch is-filled" aria-hidden="true"></span>
                Has activity
            </span>
        `;

        card.append(header, weekdays, grid, legend);

        const daySection = document.createElement('div');
        daySection.className = 'lot-calendar-day-events';
        if (animateDayEvents) daySection.classList.add('is-animating');

        const dayHeading = document.createElement('div');
        dayHeading.className = 'lot-calendar-day-heading';
        dayHeading.textContent = formatDayHeading(selectedDateKey);
        daySection.append(dayHeading);

        const dayActivities = activitiesByDate.get(selectedDateKey) ?? [];
        if (dayActivities.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'lot-calendar-empty';
            empty.textContent = 'No activities scheduled for this day.';
            daySection.append(empty);
        } else {
            dayActivities.forEach(activity => {
                const item = document.createElement('a');
                item.className = 'lot-calendar-event';
                item.href = `/activities/${activity.id}?from=map&lot=${currentLot.id}`;

                const itemTitle = document.createElement('div');
                itemTitle.className = 'lot-calendar-event-title';
                itemTitle.textContent = activity.title ?? activity.activity_type ?? 'Scheduled Activity';

                const metaParts = [
                    formatTimeRange(activity),
                    activity.activity_type,
                    activity.assignee?.username ? `Assigned to ${activity.assignee.username}` : '',
                ].filter(Boolean);

                const itemMeta = document.createElement('div');
                itemMeta.className = 'lot-calendar-event-meta';
                itemMeta.textContent = metaParts.join(' · ');

                item.append(itemTitle, itemMeta);

                if (activity.description?.trim()) {
                    const itemDesc = document.createElement('div');
                    itemDesc.className = 'lot-calendar-event-description';
                    itemDesc.textContent = activity.description.trim();
                    item.append(itemDesc);
                }

                daySection.append(item);
            });
        }

        container.append(card, daySection);
        container.dataset.selectedDate = selectedDateKey;
        monthTransition = null;
        animateDayEvents = false;
    };

    const renderLot = lot => {
        currentLot = lot;
        viewYear = today.getFullYear();
        viewMonth = today.getMonth();
        monthTransition = null;
        animateDayEvents = false;
        const activitiesByDate = getActivitiesByDate();
        selectedDateKey = pickDefaultSelectedDay(activitiesByDate);
        render();
    };

    return { renderLot };
};
