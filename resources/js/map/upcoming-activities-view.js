export const renderUpcomingActivities = (container, lot) => {
    if (!container) return;
    container.replaceChildren();

    const activities = lot.activities ?? [];
    if (activities.length === 0) {
        const empty = document.createElement('div');
        empty.className = 'text-muted small';
        empty.textContent = 'No upcoming activities scheduled.';
        container.append(empty);
        return;
    }

    activities.forEach(activity => {
        const item = document.createElement('div');
        item.className = 'lot-upcoming-activity';
        item.dataset.activityId = activity.id;

        const header = document.createElement('div');
        header.className = 'lot-upcoming-activity-header';
        const title = document.createElement('a');
        title.href = `/activities/${activity.id}?from=map&lot=${lot.id}`;
        title.className = 'lot-upcoming-activity-title';
        title.textContent = activity.title ?? '';
        const buttons = document.createElement('div');
        buttons.className = 'lot-upcoming-activity-buttons';

        for (const [action, label, icon, style] of [
            ['complete', 'Complete', 'check', 'success'],
            ['cancel', 'Cancel', 'close', 'danger'],
        ]) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = `btn btn-${style} lot-activity-button activity-${action}-button`;
            button.dataset.activityId = activity.id;
            button.dataset.activityTitle = activity.title ?? '';
            const iconElement = document.createElement('span');
            iconElement.className = 'material-icons';
            iconElement.textContent = icon;
            button.append(iconElement, document.createTextNode(` ${label}`));
            buttons.append(button);
        }

        header.append(title, buttons);
        const date = document.createElement('div');
        date.className = 'lot-upcoming-activity-date';
        date.textContent = new Date(`${activity.scheduled_date}T00:00:00`).toLocaleDateString();
        const type = document.createElement('div');
        type.className = 'lot-upcoming-activity-type';
        type.textContent = activity.activity_type ?? '';
        item.append(header, date, type);
        container.append(item);
    });
};
